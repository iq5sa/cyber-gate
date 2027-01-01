<?php

namespace App\Filament\Resources;

use App\Enums\CaseStatus;
use App\Filament\Resources\ReportResource\Pages;
use App\Models\Report;
use App\Models\ReportAttachment;
use App\Models\ReportEvent;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/**
 * Reports submitted through the public form. Staff handle them as cases
 * on the view page, but can't create or rewrite them.
 */
class ReportResource extends Resource
{
    public const ROLES = [
        'employee' => 'موظّف',
        'client' => 'عميل / مستخدم',
        'contractor' => 'متعاقد',
        'visitor' => 'زائر',
        'anonymous' => 'مُبلِّغ مجهول',
    ];

    protected static ?string $model = Report::class;

    protected static string|null|BackedEnum $navigationIcon = 'heroicon-o-shield-exclamation';

    public static function getNavigationLabel(): string
    {
        return __('dashboard.reports.plural_label');
    }

    public static function getPluralLabel(): ?string
    {
        return __('dashboard.reports.plural_label');
    }

    public static function getLabel(): ?string
    {
        return __('dashboard.reports.label');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        return Report::where('status', CaseStatus::New)->count() ?: null;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Section::make('الحادثة')->columns(3)->schema([
                TextEntry::make('reference')->label('رقم المرجع')->copyable(),
                TextEntry::make('status')->label('الحالة')->badge(),
                TextEntry::make('created_at')->label('تاريخ الإرسال')->dateTime('Y-m-d H:i'),
                TextEntry::make('assignee.name')->label('المسؤول عن الحالة')->placeholder('غير مسندة'),
                TextEntry::make('status_changed_at')->label('آخر تغيير للحالة')->dateTime('Y-m-d H:i')->placeholder('-'),
                TextEntry::make('outcome')->label('نتيجة المعالجة')->columnSpanFull()
                    ->visible(fn (Report $record) => filled($record->outcome))
                    ->extraAttributes(['style' => 'white-space: pre-line']),
                TextEntry::make('title')->label('العنوان')->columnSpanFull(),
                TextEntry::make('category')->label('التصنيف')->placeholder('-'),
                TextEntry::make('impact')->label('مستوى التأثير')->placeholder('-'),
                IconEntry::make('ongoing')->label('المشكلة مستمرة')->boolean(),
                TextEntry::make('who_affected')->label('المتأثر')->placeholder('-'),
                TextEntry::make('sensitive_data')->label('بيانات حساسة')->placeholder('-'),
                TextEntry::make('description')->label('الوصف')->columnSpanFull()
                    ->extraAttributes(['style' => 'white-space: pre-line']),
            ]),
            Section::make('مقدّم البلاغ')->columns(3)->schema([
                TextEntry::make('full_name')->label('الاسم')->placeholder('-'),
                TextEntry::make('email')->label('البريد الإلكتروني')->copyable(),
                TextEntry::make('phone')->label('الهاتف')->placeholder('-'),
                TextEntry::make('reporter_role')->label('الصفة')
                    ->formatStateUsing(fn (string $state) => self::ROLES[$state] ?? $state),
                TextEntry::make('follow_up')->label('طريقة المتابعة')->placeholder('-'),
            ]),
            Section::make('المرفقات')
                ->visible(fn (Report $record) => $record->attachments->isNotEmpty())
                ->schema([
                    RepeatableEntry::make('attachments')->hiddenLabel()->schema([
                        TextEntry::make('original_name')->hiddenLabel()
                            ->url(fn (ReportAttachment $record) => route('reports.attachments.download', $record)),
                    ]),
                ]),
            Section::make('ملاحظات داخلية')
                ->description('لا تظهر لمقدّم البلاغ.')
                ->visible(fn (Report $record) => $record->notes->isNotEmpty())
                ->schema([
                    RepeatableEntry::make('notes')->hiddenLabel()->columns(2)->schema([
                        TextEntry::make('author_name')->hiddenLabel()->weight('bold'),
                        TextEntry::make('created_at')->hiddenLabel()->dateTime('Y-m-d H:i'),
                        TextEntry::make('body')->hiddenLabel()->columnSpanFull()
                            ->extraAttributes(['style' => 'white-space: pre-line']),
                    ]),
                ]),
            Section::make('سجل الحالة')
                ->visible(fn (Report $record) => $record->events->isNotEmpty())
                ->schema([
                    RepeatableEntry::make('events')->hiddenLabel()->columns(3)->schema([
                        TextEntry::make('type')->hiddenLabel()
                            ->formatStateUsing(fn (ReportEvent $record) => self::describe($record)),
                        TextEntry::make('actor_name')->hiddenLabel(),
                        TextEntry::make('created_at')->hiddenLabel()->dateTime('Y-m-d H:i'),
                        TextEntry::make('comment')->hiddenLabel()->columnSpanFull()
                            ->visible(fn (ReportEvent $record) => filled($record->comment))
                            ->extraAttributes(['style' => 'white-space: pre-line']),
                    ]),
                ]),
        ]);
    }

    private static function describe(ReportEvent $event): string
    {
        if ($event->type === 'assignment') {
            return 'الإسناد: '.($event->from ?? 'غير مسندة').' ← '.($event->to ?? 'غير مسندة');
        }

        return 'الحالة: '.CaseStatus::from($event->from)->getLabel().' ← '.CaseStatus::from($event->to)->getLabel();
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('reference')->label('رقم المرجع')->searchable()->copyable(),
                TextColumn::make('title')->label('العنوان')->searchable()->limit(50),
                TextColumn::make('category')->label('التصنيف'),
                TextColumn::make('impact')->label('التأثير'),
                TextColumn::make('status')->label('الحالة')->badge(),
                TextColumn::make('assignee.name')->label('المسؤول')->placeholder('غير مسندة'),
                TextColumn::make('created_at')->label('تاريخ الإرسال')->dateTime('Y-m-d H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('الحالة')->options(CaseStatus::class),
                Filter::make('mine')->label('حالاتي')->toggle()
                    ->query(fn (Builder $query) => $query->where('assigned_to', auth()->id())),
                Filter::make('unassigned')->label('غير مسندة')->toggle()
                    ->query(fn (Builder $query) => $query->whereNull('assigned_to')),
            ])
            ->recordActions([ViewAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReports::route('/'),
            'view' => Pages\ViewReport::route('/{record}'),
        ];
    }
}

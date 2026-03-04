<?php

namespace App\Filament\Widgets;

use App\Models\Article;
use App\Models\Member;
use App\Models\Service;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;


class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = -2; // الرقم السالب يضمن ظهورها في أعلى الصفحة تماماً
    protected function getStats(): array
    {
        return [
            // القسم الأول: المقالات
            Stat::make('Articles', \App\Models\Article::count())
                ->description('Published Content')
                ->descriptionIcon('heroicon-m-document-text')
                ->chart([7, 3, 4, 5, 6, 3, 5, 3])
                ->color('success'),

            // القسم الثاني: التصنيفات
            Stat::make('Categories', \App\Models\Category::count())
                ->description('Total Categories')
                ->descriptionIcon('heroicon-m-list-bullet')
                ->color('primary'),

            // القسم الثالث: الأسئلة الشائعة
            Stat::make('FAQs', \App\Models\Faq::count())
                ->description('Help Center Questions')
                ->descriptionIcon('heroicon-m-question-mark-circle')
                ->color('danger'),

            // القسم الرابع: الأعضاء
            Stat::make('Members', \App\Models\Member::count())
                ->description('Total Registered')
                ->descriptionIcon('heroicon-m-users')
                ->chart([3, 5, 2, 8, 4, 7, 6])
                ->color('info'),

            // القسم الخامس: الصفحات
            Stat::make('Pages', \App\Models\Page::count())
                ->description('Static Pages')
                ->descriptionIcon('heroicon-m-document-duplicate')
                ->color('gray'),

            // القسم السادس: الخدمات
            Stat::make('Services', \App\Models\Service::count())
                ->description('Active Services')
                ->descriptionIcon('heroicon-m-wrench-screwdriver')
                ->color('warning'),
        ];
    }
}

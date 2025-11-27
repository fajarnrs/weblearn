<?php

namespace App\Filament\Widgets;

use App\Models\Post;
use App\Models\PostView;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $totalPosts = Post::count();
        $publishedPosts = Post::where('is_published', true)->count();
        $totalViews = PostView::count();
        $todayViews = PostView::whereDate('viewed_at', today())->count();
        $thisWeekViews = PostView::whereBetween('viewed_at', [now()->startOfWeek(), now()->endOfWeek()])->count();
        
        // Calculate trends
        $lastWeekViews = PostView::whereBetween('viewed_at', [
            now()->subWeek()->startOfWeek(), 
            now()->subWeek()->endOfWeek()
        ])->count();
        
        $viewsTrend = $lastWeekViews > 0 
            ? (($thisWeekViews - $lastWeekViews) / $lastWeekViews) * 100 
            : 0;
        
        $lastMonthPosts = Post::whereMonth('created_at', now()->subMonth()->month)->count();
        $thisMonthPosts = Post::whereMonth('created_at', now()->month)->count();
        
        $postsTrend = $lastMonthPosts > 0
            ? (($thisMonthPosts - $lastMonthPosts) / $lastMonthPosts) * 100
            : 0;

        return [
            Stat::make('Total Posts', $totalPosts)
                ->description($thisMonthPosts . ' posts bulan ini')
                ->descriptionIcon($postsTrend >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($postsTrend >= 0 ? 'success' : 'danger')
                ->chart([7, 3, 4, 5, 6, 3, 5, 3, $thisMonthPosts]),
            
            Stat::make('Published Posts', $publishedPosts)
                ->description(($totalPosts - $publishedPosts) . ' draft')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('info'),
            
            Stat::make('Total Views', number_format($totalViews))
                ->description($todayViews . ' views hari ini')
                ->descriptionIcon($viewsTrend >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($viewsTrend >= 0 ? 'success' : 'warning')
                ->chart(array_map(function($day) {
                    return PostView::whereDate('viewed_at', now()->subDays($day))->count();
                }, range(6, 0))),
            
            Stat::make('Views Minggu Ini', $thisWeekViews)
                ->description(sprintf('%+.1f%% dari minggu lalu', $viewsTrend))
                ->descriptionIcon($viewsTrend >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($viewsTrend >= 0 ? 'success' : 'danger'),
        ];
    }
}

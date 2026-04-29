<?php

namespace Plugins\Membership\Enums;

enum PlanFeature: string
{
    case PremiumArticles = 'can_view_premium_articles';
    case DownloadFiles   = 'can_download_files';
    case ViewVideos      = 'can_view_videos';

    public function label(): string
    {
        return match ($this) {
            self::PremiumArticles => 'Access premium articles',
            self::DownloadFiles   => 'Download files & resources',
            self::ViewVideos      => 'Access video content',
        };
    }
}

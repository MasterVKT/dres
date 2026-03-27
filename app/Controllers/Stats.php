<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\FileDepositModel;
use App\Models\ForumPostModel;
use App\Models\ForumTopicModel;
use App\Models\IdeaModel;
use App\Models\ResourceDownloadModel;
use App\Models\TrainingEnrollmentModel;

/**
 * Personal statistics page.
 */
class Stats extends BaseController
{
    /**
     * Display personal statistics for the authenticated user.
     */
    public function personal()
    {
        $userId = session()->get('user_id');
        if (! $userId) {
            return redirect()->to('/login');
        }

        $userId            = (int) $userId;
        $enrollModel       = new TrainingEnrollmentModel();
        $downloadLogModel  = new ResourceDownloadModel();
        $ideaModel         = new IdeaModel();
        $topicModel        = new ForumTopicModel();
        $postModel         = new ForumPostModel();
        $depositModel      = new FileDepositModel();

        $enrollments       = $enrollModel->getByUserWithModuleTitles($userId, 50);
        $completedModules  = $enrollModel->countCompletedByUser($userId);
        $downloadCount     = $downloadLogModel->countByUser($userId);
        $contributions     = $ideaModel->countByUser($userId) + $topicModel->countByAuthor($userId) + $postModel->countByAuthor($userId);
        $depositsCount     = $depositModel->countByUser($userId);

        $downloadsByMonth  = $this->buildMonthlyDownloadSeries($downloadLogModel, $userId);

        return view('dashboard/stats_personal', [
            'enrollments'      => $enrollments,
            'downloads_count'  => $downloadCount,
            'completed_modules'=> $completedModules,
            'contributions'    => $contributions,
            'deposits_count'   => $depositsCount,
            'chart_labels'     => $downloadsByMonth['labels'],
            'chart_data'       => $downloadsByMonth['data'],
        ]);
    }

    /**
     * Build a six-month download series for chart rendering.
     *
     * @return array{labels: list<string>, data: list<int>}
     */
    private function buildMonthlyDownloadSeries(ResourceDownloadModel $downloadLogModel, int $userId): array
    {
        $monthLabelsFr = [
            1 => 'Jan',
            2 => 'Fev',
            3 => 'Mar',
            4 => 'Avr',
            5 => 'Mai',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Aou',
            9 => 'Sep',
            10 => 'Oct',
            11 => 'Nov',
            12 => 'Dec',
        ];
        $monthLabelsEn = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'May',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Aug',
            9 => 'Sep',
            10 => 'Oct',
            11 => 'Nov',
            12 => 'Dec',
        ];

        $now       = new \DateTimeImmutable('first day of this month');
        $startDate = $now->modify('-5 months')->setTime(0, 0);
        $rawRows   = $downloadLogModel->getMonthlyCountsByUserSince($userId, $startDate->format('Y-m-d H:i:s'));
        $totals    = [];
        foreach ($rawRows as $row) {
            $monthKey = (string) ($row['month_key'] ?? '');
            if ($monthKey === '') {
                continue;
            }
            $totals[$monthKey] = (int) ($row['total'] ?? 0);
        }

        $locale = service('request')->getLocale();
        $labels = [];
        $data   = [];
        for ($i = 0; $i < 6; $i++) {
            $month = $startDate->modify('+' . $i . ' months');
            $key   = $month->format('Y-m');
            $num   = (int) $month->format('n');
            $labels[] = $locale === 'en' ? ($monthLabelsEn[$num] ?? $month->format('M')) : ($monthLabelsFr[$num] ?? $month->format('M'));
            $data[]   = $totals[$key] ?? 0;
        }

        return ['labels' => $labels, 'data' => $data];
    }
}

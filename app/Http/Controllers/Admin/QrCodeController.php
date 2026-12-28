<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\QrCodeService;
use Illuminate\Http\Response;
use Illuminate\View\View;

class QrCodeController extends Controller
{
    public function __construct(
        protected QrCodeService $qrCode
    ) {}

    public function portal(string $format): Response|View
    {
        $targetUrl = route('ikanlele.qr', ['code' => 'portal']);

        return $this->respond($targetUrl, 'qr-portal-ikanlele', 'Portal Utama IKAN LELE', $format);
    }

    public function category(Category $category, string $format): Response|View
    {
        $targetUrl = route('ikanlele.qr', ['code' => $category->qr_code]);

        return $this->respond($targetUrl, 'qr-'.$category->qr_code, $category->name, $format, $category);
    }

    protected function respond(string $targetUrl, string $filename, string $title, string $format, ?Category $category = null): Response|View
    {
        if ($format === 'svg') {
            $svg = $this->qrCode->generateSvg($targetUrl);

            return response($svg, 200, [
                'Content-Type' => 'image/svg+xml',
                'Content-Disposition' => 'attachment; filename="'.$filename.'.svg"',
            ]);
        }

        if ($format === 'png') {
            $png = $this->qrCode->generatePng($targetUrl);

            return response($png, 200, [
                'Content-Type' => 'image/png',
                'Content-Disposition' => 'attachment; filename="'.$filename.'.png"',
            ]);
        }

        abort_unless($format === 'preview', 404);

        $svgInline = $this->qrCode->generateSvg($targetUrl);

        $destinationUrl = $category
            ? route('ikanlele.category', $category->slug)
            : route('ikanlele.home');

        return view('admin.qr.preview', [
            'title' => $title,
            'targetUrl' => $targetUrl,
            'destinationUrl' => $destinationUrl,
            'svgInline' => $svgInline,
            'category' => $category,
            'downloadPngUrl' => $category
                ? route('admin.categories.qr', ['category' => $category, 'format' => 'png'])
                : route('admin.qr.portal', ['format' => 'png']),
            'downloadSvgUrl' => $category
                ? route('admin.categories.qr', ['category' => $category, 'format' => 'svg'])
                : route('admin.qr.portal', ['format' => 'svg']),
        ]);
    }
}

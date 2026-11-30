<?php

namespace App\Jobs;

use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;
use Throwable;

class RenderWorksheet implements ShouldQueue
{
    use Queueable;

    public int $timeout = 100;
    public int $tries = 1;

    public function __construct(public int $id) {}

    public function handle(): void
    {
        $sheet = DB::table('worksheets')->find($this->id);
        if (!$sheet) {
            return;
        }
        $writer = new Writer(new ImageRenderer(new RendererStyle(180, 4), new SvgImageBackEnd));
        $students = json_decode($sheet->students, true);
        foreach ($students as &$student) {
            $url = rtrim(config('app.url'), '/').'/play/'.$student['token'];
            $student['qr'] = base64_encode($writer->writeString($url));
        }
        unset($student);

        $html = view('worksheet', [
            'puzzle' => json_decode($sheet->puzzle, true), 'students' => $students,
            'teacher' => DB::table('teachers')->where('id', $sheet->teacher_id)->value('name'),
        ])->render();
        $process = new Process([config('services.weasyprint', 'weasyprint'), '-', '-']);
        $process->setInput($html)->setTimeout(90)->mustRun();
        if (!str_starts_with($process->getOutput(), '%PDF-') || !Storage::disk('local')->put("worksheets/{$this->id}.pdf", $process->getOutput())) {
            throw new \RuntimeException('Worksheet could not be stored.');
        }
        DB::table('worksheets')->where('id', $this->id)->update(['status' => 'ready']);
    }

    public function failed(Throwable $error): void
    {
        DB::table('worksheets')->where('id', $this->id)->update(['status' => 'failed']);
    }
}

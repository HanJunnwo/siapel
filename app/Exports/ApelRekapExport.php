<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class ApelRekapExport implements FromArray, WithHeadings, WithTitle, ShouldAutoSize
{
    protected array $rows;
    protected array $headings;
    protected string $title;

    public function __construct(array $headings, array $rows, string $title = 'Rekap Apel Pagi')
    {
        $this->headings = $headings;
        $this->rows     = $rows;
        $this->title    = $title;
    }

    public function array(): array
    {
        return $this->rows;
    }

    public function headings(): array
    {
        return $this->headings;
    }

    public function title(): string
    {
        return mb_substr($this->title, 0, 31);
    }
}

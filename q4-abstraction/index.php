<?php 
// Name: Titus Kwesi Hemeng | Student ID: 22487252
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    protected function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date) {}

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return 'Records: ' . $count . PHP_EOL . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $columns = $rows === [] ? [] : array_keys($rows[0]);
        $lines = [$this->formatHeader($columns)];
        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }
        $lines[] = $this->formatFooter(count($rows));
        return implode(PHP_EOL, $lines) . PHP_EOL;
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }
    protected function formatRow(array $row): string
    {
        return implode(',', array_map(static fn($value): string => (string) $value, array_values($row)));
    }
    public function getFileExtension(): string { return 'csv'; }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return '# ' . $this->title . PHP_EOL . '| ' . implode(' | ', $columns) . ' |' . PHP_EOL
            . '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';
    }
    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_map(static fn($value): string => (string) $value, array_values($row))) . ' |';
    }
    public function getFileExtension(): string { return 'md'; }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDirectory = __DIR__ . '/output';
    if (!is_dir($outputDirectory) && !mkdir($outputDirectory, 0777, true) && !is_dir($outputDirectory)) {
        throw new RuntimeException('Could not create output directory.');
    }
    $safeBasename = basename($basename);
    $path = $outputDirectory . '/' . $safeBasename . '.' . $e->getFileExtension();
    if (file_put_contents($path, $e->export($rows)) === false) {
        throw new RuntimeException('Could not save report.');
    }
    return 'output/' . $safeBasename . '.' . $e->getFileExtension();
}

$rows = [
    ['Student' => 'Ama Mensah', 'DCIT 201' => 82, 'DCIT 202' => 74],
    ['Student' => 'Kojo Owusu', 'DCIT 201' => 76, 'DCIT 202' => 68],
    ['Student' => 'Esi Boateng', 'DCIT 201' => 91, 'DCIT 202' => 85],
];
$csv = new CsvExporter('Lab Scores', '2026-12-29');
$markdown = new MarkdownExporter('Lab Scores', '2026-12-29');
echo "CSV report:" . PHP_EOL . $csv->export($rows);
echo "Markdown report:" . PHP_EOL . $markdown->export($rows);
echo 'Saved: ' . saveReport($csv, $rows, 'lab-scores') . PHP_EOL;
echo 'Saved: ' . saveReport($markdown, $rows, 'lab-scores') . PHP_EOL;

try {
    new ReportExporter('Cannot instantiate', '2026-12-29');
} catch (Error $error) {
    echo 'Abstract class instantiation rejected: ' . $error::class . PHP_EOL;
}

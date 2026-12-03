
<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

$folder = storage_path('app/private/documents/FILE DỮ LIỆU ĐÃ TẢI');

if (!is_dir($folder)) {
    die("KHONG TIM THAY THU MUC: " . $folder . PHP_EOL);
}

// Lấy danh sách file thực tế
$actualFiles = [];

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($folder, FilesystemIterator::SKIP_DOTS)
);

foreach ($iterator as $file) {
    if ($file->isFile()) {
        $name = strtolower($file->getFilename());
        $actualFiles[$name] = $file->getFilename();
    }
}

// Lấy danh sách tài liệu từ database
$documents = DB::table('documents')
    ->select('document_id', 'file_path', 'file_type')
    ->orderBy('document_id')
    ->get();

$missingFiles = [];
$matchedFiles = [];
$unregisteredFiles = [];

foreach ($documents as $doc) {
    $fileName = basename(str_replace('\\', '/', $doc->file_path));
    $key = strtolower($fileName);

    if (isset($actualFiles[$key])) {
        $matchedFiles[] = [
            'document_id' => $doc->document_id,
            'file_path' => $doc->file_path,
            'file_type' => $doc->file_type
        ];
    } else {
        $missingFiles[] = [
            'document_id' => $doc->document_id,
            'file_path' => $doc->file_path,
            'file_type' => $doc->file_type
        ];
    }
}

$databaseNames = [];

foreach ($documents as $doc) {
    $databaseNames[strtolower(basename(str_replace('\\', '/', $doc->file_path)))] = true;
}

foreach ($actualFiles as $key => $name) {
    if (!isset($databaseNames[$key])) {
        $unregisteredFiles[] = $name;
    }
}

// Ghi kết quả ra file
$output = [];

$output[] = "TONG QUAN";
$output[] = "Tong tai lieu trong database: " . $documents->count();
$output[] = "Tong file thuc te: " . count($actualFiles);
$output[] = "File khop: " . count($matchedFiles);
$output[] = "Tai lieu thieu file: " . count($missingFiles);
$output[] = "File chua co trong database: " . count($unregisteredFiles);

$output[] = "";
$output[] = "DANH SACH TAI LIEU THIEU FILE";

foreach ($missingFiles as $item) {
    $output[] = implode(" | ", $item);
}

$output[] = "";
$output[] = "DANH SACH FILE CHUA CO TRONG DATABASE";

foreach ($unregisteredFiles as $name) {
    $output[] = $name;
}

$output[] = "";
$output[] = "DANH SACH FILE KHOP CO DUONG DAN VA LOAI";

foreach ($matchedFiles as $item) {
    $output[] = implode(" | ", $item);
}

file_put_contents(
    __DIR__ . '/ket_qua_doi_chieu.txt',
    implode(PHP_EOL, $output)
);

echo implode(PHP_EOL, array_slice($output, 0, 6));
echo PHP_EOL . PHP_EOL . "Da tao file ket_qua_doi_chieu.txt" . PHP_EOL;

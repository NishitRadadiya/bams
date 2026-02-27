<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Admin\Entities\CompanyUser;
use DB;
use Modules\Company\Entities\VendorPO;
use Barryvdh\DomPDF\Facade as PDF;
use Mail;
use Storage;

class GenerateInvoicePdf extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'GenerateInvoicePdf';

    //  protected $signature = 'po:pdf 
    //     {po_id : The ID of the purchase order}
    //     {--save : Save to storage instead of downloading}
    //     {--path= : Custom storage path (default: purchase_orders)}';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate Invoice Pdf';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {

        $iNumbers = [
            'I-12116',
            'I-12098',
            'I-12506',
            'I-12834',
            'I-13207',
            'I-13210',
            'I-13525',
            'I-14246',
            'I-14220',
            'I-14247',
            'I-14392',
            'I-15075',
            'I-15381',
            'I-15159',
            'I-15954',
            'I-15987',
            'I-16150',
            'I-16150',
            'I-16533',
            'I-16657',
            'I-17170',
            'I-17187',
            'I-17438',
            'I-17439',
            'I-18120',
            'I-18127',
            'I-18753',
            'I-18540',
            'I-18755',
            'I-18752',
            'I-19095',
            'I-19094',
            'I-19470',
            'I-16212',
            'I-19871',
            'I-19870',
            'I-20094',
            'I-20487',
            'I-20764',
            'I-20762',
            'I-20825',
            'I-20824',
            'I-21608',
            'I-21333',
            'I-20987',
            'I-21044',
            'I-21334',
            'I-21609',
            'I-21045',
            'I-21043',
        ];
        $shouldSave = 'save';
        $customPath = 'path';

        // Create a new Excel spreadsheet object
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set headers for the sheet
        $sheet->setCellValue('A1', 'Invoice Number');
        $sheet->setCellValue('B1', 'Status');

        // Track row number for missing POs
        $missingPoRow = 2;

        foreach ($iNumbers as $invoiceNumber) {
            $poId = DB::table('vendor_po_invoice_master')->where('invoice_reference_no', $invoiceNumber)->value('po_id');

            if ($poId) {
                $poNumber = DB::table('vendor_po')->where('id', $poId)->value('id');

                $data = VendorPO::GeneratePOPdf($poNumber);
                $finalView = view('company::pdf.po', compact('data'))->render();
                $pdf = PDF::loadHTML($finalView);

                $filename = "PO-{$poNumber}-" . now()->format('YmdHis') . '.pdf';

                if ($shouldSave) {
                    $path = $customPath ?: 'purchase_order';
                    Storage::makeDirectory($path);

                    $fullPath = "{$path}/{$filename}";
                    $pdf->save(storage_path("app/{$fullPath}"));

                    $this->info("PDF saved to: storage/app/{$fullPath}");
                } else {
                    $this->info("Downloading purchase order PDF...");
                    return $pdf->download($filename);
                }
            } else {
                $this->info("No PO found for invoice number: {$invoiceNumber}");

                // Add missing PO details to the Excel sheet
                $sheet->setCellValue("A{$missingPoRow}", $invoiceNumber);
                $sheet->setCellValue("B{$missingPoRow}", 'PO Not Found');

                $missingPoRow++; // Increment row for next entry
            }
        }

        // Save the Excel file only if there are missing POs
        if ($missingPoRow > 2) {
            $excelFilename = "Missing_POs_" . now()->format('YmdHis') . '.xlsx';
            $excelPath = $customPath ?: 'missing_pos';

            Storage::makeDirectory($excelPath);
            $fullExcelPath = "{$excelPath}/{$excelFilename}";

            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save(storage_path("app/{$fullExcelPath}"));

            $this->info("Excel sheet created for missing POs: storage/app/{$fullExcelPath}");
        } else {
            $this->info("No missing POs found to generate an Excel sheet.");
        }



        echo 'Success';
    }
}

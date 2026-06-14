<?php

namespace Database\Seeders;

use App\Models\Machine;
use App\Models\MachineDocument;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class MachineDocumentSeeder extends Seeder
{
    public function run(): void
    {
        $machine = Machine::query()->first();

        if (! $machine) {
            return;
        }

        $filePath = "machine-documents/{$machine->id}/sample-manual.pdf";
        $pdfContent = <<<'PDF'
%PDF-1.1
1 0 obj
<< /Type /Catalog /Pages 2 0 R >>
endobj
2 0 obj
<< /Type /Pages /Kids [3 0 R] /Count 1 >>
endobj
3 0 obj
<< /Type /Page /Parent 2 0 R /MediaBox [0 0 200 200] /Contents 4 0 R >>
endobj
4 0 obj
<< /Length 44 >>
stream
BT /F1 18 Tf 20 100 Td (MRMS Sample Manual) Tj ET
endstream
endobj
xref
0 5
0000000000 65535 f 
0000000010 00000 n 
0000000062 00000 n 
0000000118 00000 n 
0000000205 00000 n 
trailer
<< /Root 1 0 R /Size 5 >>
startxref
300
%%EOF
PDF;

        Storage::disk('public')->put($filePath, $pdfContent);

        MachineDocument::query()->updateOrCreate(
            [
                'machine_id' => $machine->id,
                'title' => 'Sample Manual',
            ],
            [
                'uploaded_by' => User::query()->value('id'),
                'document_type' => 'manual',
                'file_name' => 'sample-manual.pdf',
                'original_name' => 'sample-manual.pdf',
                'file_path' => $filePath,
                'mime_type' => 'application/pdf',
                'file_size' => strlen($pdfContent),
            ],
        );
    }
}

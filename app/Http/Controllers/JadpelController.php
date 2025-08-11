<?php

namespace App\Http\Controllers;

use App\Models\Jadpel;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpWord\IOFactory as WordIOFactory;
use Smalot\PdfParser\Parser as PdfParser;
use Exception;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

class JadpelController extends Controller
{
    public function index()
    {
        $jadpels = Jadpel::latest()->get();
        return view('jadpel.index', compact('jadpels'));
    }

    public function create()
    {
        return view('jadpel.tambah');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_file' => 'required|file|mimes:xlsx,xls,csv,docx,doc,pdf|max:10240' // Max 10MB
        ]);

        try {
            $file = $request->file('nama_file');
            $originalName = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $fileName = time() . '_' . $originalName;
            
            // Simpan file ke storage
            $filePath = $file->storeAs('uploads', $fileName, 'public');
            
            $fileData = null;
            $fileType = $this->determineFileType($extension);
            
            // Proses berdasarkan tipe file
            switch ($fileType) {
                case 'excel':
                    $fileData = $this->processExcelFile($file);
                    break;
                case 'word':
                    $fileData = $this->processWordFile($file);
                    break;
                case 'pdf':
                    $fileData = $this->processPdfFile($file);
                    break;
            }
            
            // Simpan ke database
            Jadpel::create([
                'nama_file' => $fileName,
                'original_name' => $originalName,
                'file_type' => $fileType,
                'file_path' => $filePath,
                'file_data' => json_encode($fileData),
                'file_size' => $file->getSize()
            ]);

            return redirect()->route('jadpel.index')
                ->with('success', 'File berhasil diupload dan diproses.');
                
        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal mengupload file: ' . $e->getMessage());
        }
    }

    private function determineFileType($extension)
    {
        $excelExtensions = ['xlsx', 'xls', 'csv'];
        $wordExtensions = ['docx', 'doc'];
        $pdfExtensions = ['pdf'];
        
        if (in_array(strtolower($extension), $excelExtensions)) {
            return 'excel';
        } elseif (in_array(strtolower($extension), $wordExtensions)) {
            return 'word';
        } elseif (in_array(strtolower($extension), $pdfExtensions)) {
            return 'pdf';
        }
        
        return 'unknown';
    }

    private function processExcelFile($file)
    {
        try {
            $data = Excel::toArray([], $file);
            $rows = $data[0];
            
            // Hapus baris kosong
            $rows = array_filter($rows, function($row) {
                return !empty(array_filter($row));
            });

            return array_values($rows);
        } catch (Exception $e) {
            return ['error' => 'Gagal memproses file Excel: ' . $e->getMessage()];
        }
    }

    private function processWordFile($file)
    {
        try {
            // Install: composer require phpoffice/phpword
            $phpWord = WordIOFactory::load($file->getPathname());
            $content = '';
            
            foreach ($phpWord->getSections() as $section) {
                foreach ($section->getElements() as $element) {
                    if (method_exists($element, 'getText')) {
                        $content .= $element->getText() . "\n";
                    }
                }
            }
            
            return ['content' => $content];
        } catch (Exception $e) {
            return ['error' => 'Gagal memproses file Word: ' . $e->getMessage()];
        }
    }

    private function processPdfFile($file)
    {
        try {
            // Install: composer require smalot/pdfparser
            $parser = new PdfParser();
            $pdf = $parser->parseFile($file->getPathname());
            $content = $pdf->getText();
            
            return ['content' => $content];
        } catch (Exception $e) {
            return ['error' => 'Gagal memproses file PDF: ' . $e->getMessage()];
        }
    }

    public function show($id)
    {
        $jadpel = Jadpel::findOrFail($id);
        $fileData = json_decode($jadpel->file_data, true);
        
        return view('jadpel.show', compact('jadpel', 'fileData'));
    }

    public function edit($id)
    {
        $jadpel = Jadpel::findOrFail($id);
        return view('jadpel.update', compact('jadpel'));
    }

    public function update(Request $request, $id)
    {
        $jadpel = Jadpel::findOrFail($id);
        $jadpel->update($request->all());

        return redirect()->route('jadpel.index')
            ->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $jadpel = Jadpel::findOrFail($id);
        
        // Hapus file dari storage
        if (Storage::disk('public')->exists($jadpel->file_path)) {
            Storage::disk('public')->delete($jadpel->file_path);
        }
        
        $jadpel->delete();

        return redirect()->route('jadpel.index')
            ->with('success', 'Data berhasil dihapus.');
    }

    public function download($id)
    {
        $jadpel = Jadpel::findOrFail($id);
        
        if (!Storage::disk('public')->exists($jadpel->file_path)) {
            return redirect()->back()->with('error', 'File tidak ditemukan.');
        }
        
        $filePath = storage_path('app/public/' . $jadpel->file_path);
        
        return Response::download($filePath, $jadpel->original_name);
    }

    public function preview($id)
    {
        $jadpel = Jadpel::findOrFail($id);
        
        if (!Storage::disk('public')->exists($jadpel->file_path)) {
            return response()->json(['error' => 'File tidak ditemukan.'], 404);
        }

        $fileUrl = asset('storage/' . $jadpel->file_path);
        return response()->json([
            'url' => $fileUrl,
            'type' => $jadpel->file_type,
            'original_name' => $jadpel->original_name,
        ]);
    }

}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::all();
        return view('contacts.index', compact('contacts'));
    }

    public function create()
    {
        return view('contacts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:contacts',
            'phone' => [
                'required',
                'regex:/^\+\(\d{1,3}\)\s\d{10}$/'
                ],
            ], [
                'phone.regex' => 'Phone must be in the format +(90) 1234567890',
            ]);

        Contact::create($request->all());
        return redirect()->route('contacts.index');
    }

    public function edit($id)
    {
        $contact = Contact::findOrFail($id);
        return view('contacts.edit', compact('contact'));
    }

    public function update(Request $request, $id)
    {
        $contact = Contact::findOrFail($id);
        $request->validate([
            'name' => 'required',
            'email' => "required|email|unique:contacts,email,$id",
            'phone' => [
                'required',
                'regex:/^\+\(\d{1,3}\)\s\d{10}$/'
                ],
            ], [
                'phone.regex' => 'Phone must be in the format +(90) 1234567890',
            ]);

        $contact->update($request->all());
        return redirect()->route('contacts.index');
    }

    public function destroy($id)
    {
        Contact::destroy($id);
        return redirect()->route('contacts.index');
    }

    public function showImportForm()
    {
        return view('contacts.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'import_file' => 'required|file',
        ]);

        try {
            $file = $request->file('import_file');
            $xmlContent = file_get_contents($file->getRealPath());
            $xml = simplexml_load_string($xmlContent, "SimpleXMLElement", LIBXML_NOCDATA);

            if (!$xml) {
                return back()->withErrors(['import_file' => 'Unable to parse XML file.']);
            }

            // Convert to array
            $contacts = json_decode(json_encode($xml), true);
            $items = $contacts['contact'] ?? $contacts;

            // Normalize single contact to array
            if (isset($items['name'])) {
                $items = [$items];
            }

            $imported = 0;
            $skipped = 0;

            foreach ($items as $item) {
                $validator = Validator::make($item, [
                    'name' => 'required|string|max:255',
                    'phone' => [
                        'required',
                        'regex:/^\+\(\d{1,3}\)\s\d{10}$/'
                        ],
                    ], [
                        'phone.regex' => 'Phone must be in the format +(90) 1234567890',
                    ]
                );

                if ($validator->fails()) {
                    $skipped++;
                    continue; // skip invalid entry
                }

                Contact::create([
                    'name' => $item['name'],
                    'email' => $item['email'],
                    'phone' => $item['phone'],
                ]);

                $imported++;
            }

            return redirect()->route('contacts.index')->with('success', "Imported: $imported, Skipped: $skipped invalid or duplicate entries.");

        } catch (\Exception $e) {
            return back()->withErrors(['import_file' => 'Invalid XML format or structure.']);
        }
    }
}

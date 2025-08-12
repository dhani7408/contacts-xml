<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\UpdateContactRequest;
use App\Http\Requests\ImportContactsRequest;
use App\Models\Contact;
use App\Services\ContactService;
use Yajra\DataTables\Facades\DataTables;

class ContactController extends Controller
{
    protected $contactService;

    public function __construct(ContactService $contactService) {
        $this->contactService = $contactService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Check if it's an AJAX request
        if (request()->ajax()) {
            $query = Contact::select(['id', 'name', 'phone']);

            return DataTables::of($query)
                ->addColumn('actions', function ($contact) {
                    $edit = route('contacts.edit', $contact->id);
                    $delete = route('contacts.destroy', $contact->id);

                    return '
                        <a href="'.$edit.'" class="btn btn-sm btn-info">Edit</a>
                        <form action="'.$delete.'" method="POST" style="display:inline">
                            '.csrf_field().method_field('DELETE').'
                            <button class="btn btn-sm btn-danger" onclick="return confirm(\'Delete?\')">Delete</button>
                        </form>
                    ';
                })
                ->rawColumns(['actions'])
                ->make(true);
        }

        // Normal page load
        return view('contacts.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('contacts.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreContactRequest $request)
    {
        $this->contactService->create($request->validated());
        return redirect()->route('contacts.index')->with('success', 'Contact created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Contact $contact)
    {
        return view('contacts.edit', compact('contact'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateContactRequest $request, Contact $contact)
    {
        $this->contactService->update($contact, $request->validated());
        return redirect()->route('contacts.index')->with('success', 'Contact updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contact $contact)
    {
        $this->contactService->delete($contact);
        return redirect()->route('contacts.index')->with('success', 'Contact deleted.');
    }

    public function importForm()
    {
        return view('contacts.import');
    }

    public function import(ImportContactsRequest $request)
    {
        $file = $request->file('xml_file'); 
        $path = $file->getRealPath();
        $xml = simplexml_load_file($path);

        $result = $this->contactService->importFromXml($xml);

        return redirect()
            ->route('contacts.index')
            ->with('success', "Imported: {$result['inserted']} new, {$result['updated']} updated.");
    }
}

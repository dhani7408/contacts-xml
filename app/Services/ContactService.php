<?php

namespace App\Services;

use App\Models\Contact;
use Illuminate\Support\Facades\DB;
use SimpleXMLElement;

class ContactService
{
    public function create(array $data): Contact
    {
        $data['phone_normalized'] = Contact::normalizePhone($data['phone']);
        return Contact::create($data);
    }

    public function update(Contact $contact, array $data): Contact
    {
        $data['phone_normalized'] = Contact::normalizePhone($data['phone']);
        $contact->update($data);
        return $contact;
    }

    public function delete(Contact $contact): bool
    {
        return $contact->delete();
    }

    public function importFromXml(SimpleXMLElement $xml): array
    {
        $items = [];
        if ($xml->getName() === 'contacts') {
            $items = $xml->contact;
        } elseif (isset($xml->contact)) {
            $items = $xml->contact;
        }

        $inserted = 0;
        $updated  = 0;

        DB::transaction(function () use ($items, &$inserted, &$updated) {
            foreach ($items as $node) {
                $name  = trim((string) $node->name);
                $phone = trim((string) $node->phone);

                if (!$phone) continue;

                $norm = Contact::normalizePhone($phone);
                $contact = Contact::updateOrCreate(
                    ['phone_normalized' => $norm],
                    ['name' => $name, 'phone' => $phone, 'phone_normalized' => $norm]
                );

                $contact->wasRecentlyCreated ? $inserted++ : $updated++;
            }
        });

        return compact('inserted', 'updated');
    }
}

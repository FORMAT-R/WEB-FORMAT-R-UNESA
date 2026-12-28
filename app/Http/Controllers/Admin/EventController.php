<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\EventDocumentation;
use App\Models\EventSpeaker;
use App\Models\Member;

class EventController extends Controller
{
    use \App\Traits\ImageUploadTrait;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $events = Event::latest('start_date')->get();
        return view('admin.events.index', compact('events'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departments = \App\Models\Department::all();
        $members = Member::with('department')->orderBy('name')->get();
        return view('admin.events.create', compact('departments', 'members'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        [$committeeRules, $committeeMessages] = $this->committeeValidationRules($request);

        $validated = $request->validate(array_merge([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'output' => 'nullable|string',
            'location' => 'required|string|max:255',
            'organizer' => 'nullable|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:upcoming,ongoing,completed',
            'registration_link' => 'nullable|url|max:255',
            'image' => 'nullable|image|max:10240',
            'lpj_file' => 'nullable|file|mimes:pdf|max:5120',
            'proposal_file' => 'nullable|file|mimes:pdf|max:5120',
            'participant_count' => 'nullable|integer|min:0',
        ], $committeeRules), $committeeMessages);

        $validated['slug'] = Str::slug($validated['title']);

        if ($request->hasFile('image')) {
            $validated['image'] = $this->uploadImageWebp($request->file('image'), 'events/images');
        }
        
        if ($request->hasFile('proposal_file')) {
            $validated['proposal_file'] = $request->file('proposal_file')->store('events/documents', 'public');
        }
        
        if ($request->hasFile('lpj_file')) {
            $validated['lpj_file'] = $request->file('lpj_file')->store('events/documents', 'public');
        }

        DB::transaction(function () use ($request, $validated) {
            $event = Event::create($validated);
            $this->saveRelations($request, $event);
        });

        return redirect()->route('admin.events.index')->with('success', 'Agenda berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $event = Event::findOrFail($id);
        return view('admin.events.show', compact('event'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $event = Event::with(['documentations', 'committees'])->findOrFail($id);
        $departments = \App\Models\Department::all();
        $members = Member::with('department')->orderBy('name')->get();
        return view('admin.events.edit', compact('event', 'departments', 'members'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $event = Event::findOrFail($id);

        [$committeeRules, $committeeMessages] = $this->committeeValidationRules($request);

        $validated = $request->validate(array_merge([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'output' => 'nullable|string',
            'location' => 'required|string|max:255',
            'organizer' => 'nullable|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:upcoming,ongoing,completed',
            'registration_link' => 'nullable|url|max:255',
            'image' => 'nullable|image|max:10240',
            'lpj_file' => 'nullable|file|mimes:pdf|max:5120',
            'proposal_file' => 'nullable|file|mimes:pdf|max:5120',
            'participant_count' => 'nullable|integer|min:0',
        ], $committeeRules), $committeeMessages);

        $validated['slug'] = Str::slug($validated['title']);

        if ($request->hasFile('image')) {
            if ($event->image) {
                Storage::disk('public')->delete($event->image);
            }
            $validated['image'] = $this->uploadImageWebp($request->file('image'), 'events/images');
        }
        
        if ($request->hasFile('proposal_file')) {
            if ($event->proposal_file) {
                Storage::disk('public')->delete($event->proposal_file);
            }
            $validated['proposal_file'] = $request->file('proposal_file')->store('events/documents', 'public');
        }
        
        if ($request->hasFile('lpj_file')) {
            if ($event->lpj_file) {
                Storage::disk('public')->delete($event->lpj_file);
            }
            $validated['lpj_file'] = $request->file('lpj_file')->store('events/documents', 'public');
        }

        DB::transaction(function () use ($request, $event, $validated) {
            $event->update($validated);
            $this->saveRelations($request, $event);
        });

        return redirect()->route('admin.events.index')->with('success', 'Agenda berhasil diperbarui.');
    }

    /**
     * Validasi baris panitia yang dikirim dari form create/edit event.
     *
     * Baris yang benar-benar kosong (mis. baris default form) diabaikan.
     * Begitu salah satu kolom/berkas terisi, nama dan jabatan wajib diisi.
     */
    private function committeeValidationRules(Request $request): array
    {
        $rules = [];
        $messages = [];

        $committees = $request->input('committees');
        $committees = is_array($committees) ? $committees : [];

        $committeeFiles = $request->file('committees');
        $fileIndices = is_array($committeeFiles) ? array_keys($committeeFiles) : [];

        $indices = array_unique(array_merge(array_keys($committees), $fileIndices));

        foreach ($indices as $idx) {
            $committee = is_array($committees[$idx] ?? null) ? $committees[$idx] : [];
            $name = trim((string) ($committee['name'] ?? ''));
            $role = trim((string) ($committee['role'] ?? ''));
            $hasPhoto = $request->file("committees.{$idx}.photo") !== null;

            if ($name === '' && $role === '' && !$hasPhoto) {
                continue;
            }

            $row = (int) $idx + 1;

            $rules["committees.{$idx}.name"] = ['required', 'string', 'max:255'];
            $rules["committees.{$idx}.role"] = ['required', 'string', 'max:255'];
            $rules["committees.{$idx}.sort_order"] = ['nullable', 'integer', 'min:0'];
            $rules["committees.{$idx}.photo"] = ['nullable', 'image', 'max:10240'];

            $messages["committees.{$idx}.name.required"] = "Nama panitia baris ke-{$row} wajib diisi.";
            $messages["committees.{$idx}.name.max"] = "Nama panitia baris ke-{$row} maksimal 255 karakter.";
            $messages["committees.{$idx}.role.required"] = "Jabatan panitia baris ke-{$row} wajib diisi.";
            $messages["committees.{$idx}.role.max"] = "Jabatan panitia baris ke-{$row} maksimal 255 karakter.";
            $messages["committees.{$idx}.photo.image"] = "Foto panitia baris ke-{$row} harus berupa gambar.";
            $messages["committees.{$idx}.photo.max"] = "Ukuran foto panitia baris ke-{$row} maksimal 10 MB.";
            $messages["committees.{$idx}.photo.uploaded"] = "Foto panitia baris ke-{$row} gagal diunggah.";
        }

        return [$rules, $messages];
    }

    private function saveRelations(Request $request, Event $event)
    {
        // Save Committees
        if ($request->has('committees')) {
            $existingCommitteeIds = $event->committees->pluck('id')->toArray();
            $updatedCommitteeIds = [];

            foreach ($request->committees as $idx => $c) {
                $name = trim((string) ($c['name'] ?? ''));
                $role = trim((string) ($c['role'] ?? ''));
                $hasNewPhoto = $request->hasFile("committees.{$idx}.photo");

                // Baris kosong tidak disimpan; baris terisi sebagian sudah ditolak validasi.
                if ($name === '' && $role === '' && !$hasNewPhoto) {
                    continue;
                }

                $data = [
                    'name' => $name,
                    'role' => $role,
                    'sort_order' => $c['sort_order'] ?? $idx,
                ];

                if ($hasNewPhoto) {
                    $data['photo'] = $this->uploadImageWebp($request->file("committees.{$idx}.photo"), 'events/committees');
                } elseif (!empty($c['existing_photo'])) {
                    $data['photo'] = $c['existing_photo'];
                }

                // Hanya cocokkan ID dengan panitia milik event ini.
                $committee = !empty($c['id'])
                    ? $event->committees()->whereKey($c['id'])->first()
                    : null;

                if ($committee) {
                    $committee->update($data);
                    $updatedCommitteeIds[] = $committee->id;
                } else {
                    $newCommittee = $event->committees()->create($data);
                    $updatedCommitteeIds[] = $newCommittee->id;
                }
            }

            // Delete removed committees
            $toDelete = array_diff($existingCommitteeIds, $updatedCommitteeIds);
            foreach ($toDelete as $id) {
                $c = $event->committees()->find($id);
                if ($c) {
                    if ($c->photo && !Member::where('photo', $c->photo)->orWhere('photo_sorotan', $c->photo)->orWhere('photo_nobg', $c->photo)->exists()) {
                        Storage::disk('public')->delete($c->photo);
                    }
                    $c->delete();
                }
            }
        }

        // Save Documentations (only if ongoing or completed)
        if (in_array($event->status, ['ongoing', 'completed'])) {
            $existingDocIds = $event->documentations->pluck('id')->toArray();
            $updatedDocIds = [];

            $rawDocs = is_array($request->input('documentations')) ? $request->input('documentations') : [];
            $rawDocFiles = is_array($request->file('documentations')) ? $request->file('documentations') : [];
            $allDocIndices = array_unique(array_merge(array_keys($rawDocs), array_keys($rawDocFiles)));
            sort($allDocIndices);

            $savedCount = 0;
            foreach ($allDocIndices as $idx) {
                if ($savedCount >= 15) break; // Limit to 15 photos

                $d = $rawDocs[$idx] ?? [];
                $docId = !empty($d['id']) && !str_starts_with((string)$d['id'], '17') ? $d['id'] : null;
                $hasNewPhoto = $request->hasFile("documentations.{$idx}.photo");

                // Case 1: Existing documentation
                if ($docId) {
                    $doc = EventDocumentation::where('event_id', $event->id)->find($docId);
                    if ($doc) {
                        $data = [
                            'title' => $d['title'] ?? $doc->title,
                        ];

                        if ($hasNewPhoto) {
                            if ($doc->photo) {
                                Storage::disk('public')->delete($doc->photo);
                            }
                            $data['photo'] = $this->uploadImageWebp($request->file("documentations.{$idx}.photo"), 'events/documentations');
                        }

                        $doc->update($data);
                        $updatedDocIds[] = $doc->id;
                        $savedCount++;
                    }
                } 
                // Case 2: New documentation with uploaded photo
                elseif ($hasNewPhoto) {
                    $photoPath = $this->uploadImageWebp($request->file("documentations.{$idx}.photo"), 'events/documentations');
                    $newDoc = $event->documentations()->create([
                        'title' => $d['title'] ?? null,
                        'photo' => $photoPath,
                    ]);
                    $updatedDocIds[] = $newDoc->id;
                    $savedCount++;
                }
                // Case 3: New card without photo is safely skipped
            }

            // Delete removed documentations (only if the documentation form was submitted)
            if ($request->has('documentations_submitted')) {
                $toDeleteDocs = array_diff($existingDocIds, $updatedDocIds);
                foreach ($toDeleteDocs as $id) {
                    $d = EventDocumentation::find($id);
                    if ($d) {
                        if ($d->photo) {
                            Storage::disk('public')->delete($d->photo);
                        }
                        $d->delete();
                    }
                }
            }
        }

        // Save Speakers
        if ($request->has('speakers')) {
            $existingSpeakerIds = $event->speakers->pluck('id')->toArray();
            $updatedSpeakerIds = [];

            foreach ($request->speakers as $idx => $s) {
                if (empty($s['name'])) continue;

                $data = [
                    'name' => $s['name'],
                    'role' => $s['role'] ?? null,
                    'topic' => $s['topic'] ?? null,
                    'sort_order' => $s['sort_order'] ?? $idx,
                ];

                if (isset($s['photo']) && $request->hasFile("speakers.{$idx}.photo")) {
                    $data['photo'] = $this->uploadImageWebp($s['photo'], 'events/speakers');
                }

                if (isset($s['id']) && $s['id'] && !str_starts_with($s['id'], '17')) { // exclude mock IDs created by Date.now() from JS
                    $speaker = EventSpeaker::find($s['id']);
                    if ($speaker) {
                        $speaker->update($data);
                        $updatedSpeakerIds[] = $speaker->id;
                    } else {
                        $newSpeaker = $event->speakers()->create($data);
                        $updatedSpeakerIds[] = $newSpeaker->id;
                    }
                } else {
                    $newSpeaker = $event->speakers()->create($data);
                    $updatedSpeakerIds[] = $newSpeaker->id;
                }
            }

            // Delete removed speakers
            $toDeleteSpeakers = array_diff($existingSpeakerIds, $updatedSpeakerIds);
            foreach ($toDeleteSpeakers as $id) {
                $s = EventSpeaker::find($id);
                if ($s) {
                    if ($s->photo) Storage::disk('public')->delete($s->photo);
                    $s->delete();
                }
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $event = Event::findOrFail($id);
        
        if ($event->image) {
            Storage::disk('public')->delete($event->image);
        }
        if ($event->proposal_file) {
            Storage::disk('public')->delete($event->proposal_file);
        }
        if ($event->lpj_file) {
            Storage::disk('public')->delete($event->lpj_file);
        }
        foreach ($event->documentations as $doc) {
            if ($doc->photo) {
                Storage::disk('public')->delete($doc->photo);
            }
        }
        
        $event->delete();

        return redirect()->route('admin.events.index')->with('success', 'Agenda berhasil dihapus.');
    }
}


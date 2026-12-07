<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\MissionReport;
use App\Models\MissionOrder;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;

#[Title('Gestion des Rapports de mission - CNDD ONG')]
#[Layout('layouts.admin')]
class MissionReportManager extends Component
{
    use WithPagination, WithFileUploads;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'reportId';

    protected $paginationTheme = 'bootstrap';

    #[Url] public string $search = '';
    public int $perPage = 10;

    // Propriétés Formulaire
    public ?int $reportId = null;
    public ?int $mission_order_id = null;
    public string $summary = '';
    public string $status = 'brouillon';
    public $file;
    public ?string $existingFile = null;

    public bool $isEdit = false;

    protected function rules(): array
    {
        return [
            'mission_order_id' => 'required|exists:mission_orders,id',
            'summary' => 'required|string|min:20',
            'status' => 'required|in:brouillon,validee,approuvee',
            'file' => $this->isEdit ? 'nullable|mimes:pdf,jpg,png|max:5120' : 'required|mimes:pdf,jpg,png|max:5120',
        ];
    }

    public function resetFields(): void
    {
        $this->reset(['mission_order_id', 'summary', 'status', 'file', 'existingFile', 'reportId', 'isEdit']);
        $this->resetErrorBag();
    }

    public function edit(int $id): void
    {
        $this->resetErrorBag();
        $report = MissionReport::findOrFail($id);
        $this->reportId = $report->id;
        $this->mission_order_id = $report->mission_order_id;
        $this->summary = $report->summary;
        $this->status = $report->status;
        $this->existingFile = $report->file_path;
        $this->isEdit = true;
        
        // On notifie Quill pour mettre à jour le contenu
        $this->dispatch('setQuillContent', content: $this->summary);
    }

    public function save(): void
    {
        $this->validate();

        $path = $this->existingFile;
        if ($this->file) {
            if ($this->existingFile) \App\Services\PrivateFileStorage::delete($this->existingFile);
            $path = \App\Services\PrivateFileStorage::store($this->file, 'missions/reports');
        }

        MissionReport::updateOrCreate(['id' => $this->reportId], [
            'mission_order_id' => $this->mission_order_id,
            'summary' => $this->summary,
            'status' => $this->status,
            'file_path' => $path,
            'submitted_at' => now(),
        ]);

        $this->notify('success', $this->isEdit ? 'Rapport mis à jour.' : 'Rapport de mission soumis avec succès.');

        $this->resetFields();
        $this->dispatch('clearQuill');
    }


    public function delete(): void
    {
        $report = MissionReport::findOrFail($this->reportId);
        if ($report->file_path) \App\Services\PrivateFileStorage::delete($report->file_path);
        $report->delete();

        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Rapport supprimé.');
        $this->resetFields();
    }

    public function render()
    {
        return view('livewire.admin.mission-report-manager', [
            'reports' => MissionReport::with(['missionOrder.member', 'missionOrder.project'])
                ->whereHas('missionOrder', function($q) {
                    $q->where('destination', 'like', "%{$this->search}%");
                })
                ->latest()
                ->paginate($this->perPage),
            'missions' => MissionOrder::whereIn('status', ['approved', 'completed'])
                ->latest()->get()
        ])->layout('layouts.admin');
    }
}
<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\TeamMember;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Designation;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Url;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Title;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;

#[Title('Gestion du Staff - CNDD ONG')]
#[Layout('layouts.admin')]
class StaffList extends Component
{
    use WithPagination, WithFileUploads;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'memberId';

    protected $paginationTheme = 'bootstrap';

    // Table State
    #[Url] public string $search = '';
    public int $perPage = 10;
    #[Locked] public string $sortField = 'full_name';
    #[Locked] public string $sortDirection = 'asc';

    // Propriétés Formulaire (Staff)
    public ?int $memberId = null;
    public string $full_name = '';
    public string $employee_id = '';
    public string $email = '';
    public string $phone = '';
    public string $password = '';
    public ?int $branch_id = null;
    public ?int $department_id = null;
    public ?int $designation_id = null;
    public string $employment_type = 'full-time';
    public string $status = 'Active';
    public $photo;
    public ?string $existingPhoto = null;

    public string $date_of_birth = '';
    public string $gender = 'male';

    public string $date_of_joining = '';

    public bool $isEdit = false;

    // Listes dynamiques
    public $departments = [];
    public $designations = [];

    protected function rules(): array
    {
        return [
            'full_name' => 'required|string|min:3',
            'email' => 'required|email|unique:team_members,email,' . $this->memberId,
            'employee_id' => 'required|unique:team_members,employee_id,' . $this->memberId,
            'branch_id' => 'required|exists:branches,id',
            'department_id' => 'required|exists:departments,id',
            'designation_id' => 'required|exists:designations,id',
            'employment_type' => 'required|in:full-time,part-time,contract,internship',
            'date_of_joining' => 'required|date',
            'status' => 'required|in:Active,Inactive,Probation',
            'photo' => 'nullable|image|max:1024',
        ];
    }

    public function updatedBranchId($value): void
    {
        $this->departments = Department::where('branch_id', $value)->get();
        $this->reset(['department_id', 'designation_id', 'designations']);
    }

    public function updatedDepartmentId($value): void
    {
        $this->designations = Designation::where('department_id', $value)->get();
        $this->reset('designation_id');
    }

    public function openModal(): void
    {
        $this->resetFields();
        $this->employee_id = 'CNDD-' . date('Y') . '-' . strtoupper(Str::random(4));
        $this->dispatch('openStaffModal');
    }

    public function resetFields(): void
    {
        $this->reset(['full_name', 'employee_id', 'email', 'phone', 'password', 'branch_id', 'department_id', 'designation_id', 'photo', 'existingPhoto', 'memberId', 'isEdit', 'departments', 'designations']);
        $this->resetErrorBag();
    }

    public function edit(int $id): void
    {
        $this->resetFields();
        $staff = TeamMember::findOrFail($id);
        $this->memberId = $staff->id;
        $this->full_name = $staff->full_name;
        $this->employee_id = $staff->employee_id;
        $this->email = $staff->email;
        $this->phone = $staff->phone ?? '';
        $this->date_of_birth = $staff->date_of_birth;
        $this->gender = $staff->gender;
        $this->branch_id = $staff->branch_id;
        $this->department_id = $staff->department_id;
        $this->designation_id = $staff->designation_id;
        $this->employment_type = $staff->employment_type;
        $this->date_of_joining = $staff->date_of_joining;
        $this->status = $staff->status;
        $this->existingPhoto = $staff->photo;

        // Charger les listes liées
        $this->departments = Department::where('branch_id', $this->branch_id)->get();
        $this->designations = Designation::where('department_id', $this->department_id)->get();
        
        $this->isEdit = true;
        $this->dispatch('openStaffModal');
    }

    public function save(): void
    {
        $this->validate();

        $photoPath = $this->existingPhoto;
        if ($this->photo) {
            if ($this->existingPhoto) Storage::disk('public')->delete($this->existingPhoto);
            $photoPath = app(\App\Support\ImageOptimizer::class)->store($this->photo, 'employees', 700);
        }

        $data = [
            'full_name' => $this->full_name,
            'employee_id' => $this->employee_id,
            'email' => $this->email,
            'phone' => $this->phone,
            'branch_id' => $this->branch_id,
            'date_of_birth' => $this->date_of_birth,
            'gender' => $this->gender,
            'department_id' => $this->department_id,
            'designation_id' => $this->designation_id,
            'employment_type' => $this->employment_type,
            'date_of_joining' => $this->date_of_joining,
            'status' => $this->status,
            'photo' => $photoPath,
        ];

        if ($this->password) {
            $data['password'] = Hash::make($this->password);
        } elseif (!$this->isEdit) {
            $data['password'] = Hash::make('cndd@2026');
        }

        TeamMember::updateOrCreate(['id' => $this->memberId], $data);

        $this->dispatch('closeStaffModal');
        $this->notify('success', $this->isEdit ? 'Profil personnel mis à jour.' : 'Nouveau collaborateur ajouté.');
        $this->resetFields();
    }


    public function delete(): void
    {
        $staff = TeamMember::findOrFail($this->memberId);
        if ($staff->photo) Storage::disk('public')->delete($staff->photo);
        $staff->delete();

        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Compte supprimé définitivement.');
        $this->resetFields();
    }

    public function render()
    {
        return view('livewire.admin.staff-list', [
            'staffMembers' => TeamMember::with(['department', 'designation', 'branch'])
                ->where(fn ($q) => $q
                    ->where('full_name', 'like', "%{$this->search}%")
                    ->orWhere('employee_id', 'like', "%{$this->search}%"))
                ->orderBy($this->sortField, $this->sortDirection)
                ->paginate($this->perPage),
            'branches' => Branch::all()
        ])->layout('layouts.admin');
    }
}
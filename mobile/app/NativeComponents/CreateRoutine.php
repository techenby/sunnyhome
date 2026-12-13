<?php

namespace App\NativeComponents;

use App\Concerns\ChecksSunnySync;
use App\Concerns\ManagesRoutineForm;
use App\Models\Routine;
use Illuminate\View\View;

class CreateRoutine extends Component
{
    use ChecksSunnySync;
    use ManagesRoutineForm;

    protected bool $hidesTabBar = true;

    public function mount(): void
    {
        $this->initializeTeam();
        $this->startsOn = $this->teamToday()->toDateString();
    }

    public function save(): void
    {
        $this->error = $this->validationError();

        if ($this->error !== '') {
            return;
        }

        $this->saveRecord(Routine::class, [...$this->routinePayload(), ...$this->ownerPayload(creating: true)]);
    }

    public function render(): View
    {
        return view('native.create-routine');
    }
}

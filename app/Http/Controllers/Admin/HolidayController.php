<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HolidayRequest;
use App\Models\Holiday;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HolidayController extends Controller
{
    public function index(): View
    {
        $holidays = Holiday::query()
            ->orderBy('date')
            ->paginate(20);

        return view('admin.holidays.index', [
            'holidays' => $holidays,
        ]);
    }

    public function create(): View
    {
        return view('admin.holidays.create');
    }

    public function store(HolidayRequest $request): RedirectResponse
    {
        Holiday::query()->create($request->validated());

        return redirect()
            ->route('admin.holidays.index')
            ->with('status', 'Feriado criado com sucesso.');
    }

    public function edit(Holiday $holiday): View
    {
        return view('admin.holidays.edit', [
            'holiday' => $holiday,
        ]);
    }

    public function update(HolidayRequest $request, Holiday $holiday): RedirectResponse
    {
        $holiday->update($request->validated());

        return redirect()
            ->route('admin.holidays.index')
            ->with('status', 'Feriado atualizado com sucesso.');
    }

    public function destroy(Holiday $holiday): RedirectResponse
    {
        $holiday->delete();

        return redirect()
            ->route('admin.holidays.index')
            ->with('status', 'Feriado removido com sucesso.');
    }
}

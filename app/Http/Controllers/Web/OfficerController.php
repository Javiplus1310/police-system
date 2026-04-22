<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Domain\Officer\Repositories\OfficerRepositoryInterface;
use Domain\Officer\ValueObjects\OfficerId;
use Domain\Officer\ValueObjects\Rank;
use Domain\Officer\ValueObjects\Unit;

class OfficerController extends Controller
{
    public function __construct(
        private readonly OfficerRepositoryInterface $officerRepository,
    ) {}

    public function index(Request $request)
    {
        if ($unitCode = $request->query('unit')) {
            $officers = $this->officerRepository->findByUnit(Unit::fromCode($unitCode));
        } else {
            $officers = $this->officerRepository->findAll((int) $request->query('page', 1), 20);
        }

        $officers = array_map(fn($o) => [
            'id'         => $o->id()->value(),
            'full_name'  => $o->fullName(),
            'rank'       => $o->rank()->value(),
            'rank_label' => $o->rank()->label(),
            'rank_level' => $o->rank()->level(),
            'unit'       => $o->unit()->code(),
            'unit_name'  => $o->unit()->name(),
            'is_active'  => $o->isActive(),
            'joined_at'  => $o->joinedAt()->format('Y-m-d'),
        ], $officers);

        $units = array_map(
            fn($code, $name) => ['code' => $code, 'name' => $name],
            array_keys(Unit::allUnits()), array_values(Unit::allUnits())
        );

        $ranks = array_map(
            fn($r) => ['value' => $r, 'label' => Rank::fromString($r)->label(), 'level' => Rank::fromString($r)->level()],
            Rank::allRanks()
        );

        return view('officers.index', compact('officers', 'units', 'ranks'));
    }

    public function assignUnit(Request $request, string $id)
    {
        try {
            $officer = $this->officerRepository->findById(OfficerId::fromString($id));
            $officer->assignToUnit(Unit::fromCode($request->input('unit')));
            $this->officerRepository->save($officer);
            return redirect()->route('officers.index')->with('success', 'Unidad asignada correctamente.');
        } catch (\Exception $e) {
            return redirect()->route('officers.index')->with('error', $e->getMessage());
        }
    }

    public function promote(Request $request, string $id)
    {
        try {
            $officer = $this->officerRepository->findById(OfficerId::fromString($id));
            $officer->promote(Rank::fromString($request->input('rank')));
            $this->officerRepository->save($officer);
            return redirect()->route('officers.index')->with('success', 'Rango actualizado correctamente.');
        } catch (\Exception $e) {
            return redirect()->route('officers.index')->with('error', $e->getMessage());
        }
    }
}
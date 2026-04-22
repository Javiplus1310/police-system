<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Application\Report\Commands\CreateReportCommand;
use Application\Report\Commands\ApproveReportCommand;
use Application\Report\Commands\CloseReportCommand;
use Application\Report\Handlers\CreateReportHandler;
use Application\Report\Handlers\ApproveReportHandler;
use Application\Report\Handlers\CloseReportHandler;
use Domain\Officer\Repositories\OfficerRepositoryInterface;
use Domain\Report\Repositories\ReportRepositoryInterface;
use Domain\Report\ValueObjects\ReportId;
use Domain\Report\ValueObjects\ReportType;
use Domain\Report\ValueObjects\ReportStatus;

class ReportController extends Controller
{
    public function __construct(
        private readonly CreateReportHandler       $createHandler,
        private readonly ApproveReportHandler      $approveHandler,
        private readonly CloseReportHandler        $closeHandler,
        private readonly ReportRepositoryInterface $reportRepository,
        private readonly OfficerRepositoryInterface $officerRepository,
    ) {}

    private function reportToArray(\Domain\Report\Entities\Report $r): array
    {
        return [
            'id'            => $r->id()->value(),
            'officer_id'    => $r->officerId(),
            'title'         => $r->title(),
            'description'   => $r->description(),
            'type'          => $r->type()->value(),
            'type_label'    => $r->type()->label(),
            'status'        => $r->status()->value(),
            'created_at'    => $r->createdAt()->format('Y-m-d H:i:s'),
            'closed_at'     => $r->closedAt()?->format('Y-m-d H:i:s'),
            'closing_notes' => $r->closingNotes(),
        ];
    }

    public function index(Request $request)
    {
        if ($status = $request->query('status')) {
            $reports = $this->reportRepository->findByStatus(ReportStatus::fromString($status));
        } elseif ($type = $request->query('type')) {
            $reports = $this->reportRepository->findByType(ReportType::fromString($type));
        } else {
            $reports = $this->reportRepository->findAll((int) $request->query('page', 1), 20);
        }

        $reports = array_map(fn($r) => $this->reportToArray($r), $reports);
        $types   = array_map(
            fn($v, $l) => ['value' => $v, 'label' => $l],
            array_keys(ReportType::allTypes()), array_values(ReportType::allTypes())
        );

        return view('reports.index', compact('reports', 'types'));
    }

    public function create()
    {
        $types = array_map(
            fn($v, $l) => ['value' => $v, 'label' => $l],
            array_keys(ReportType::allTypes()), array_values(ReportType::allTypes())
        );
        $officersList = $this->officerRepository->findAll(1, 100);
        $officers = array_map(fn($o) => [
            'id'         => $o->id()->value(),
            'full_name'  => $o->fullName(),
            'rank_label' => $o->rank()->label(),
        ], $officersList);

        return view('reports.create', compact('types', 'officers'));
    }

    public function store(Request $request)
    {
        try {
            $this->createHandler->handle(new CreateReportCommand(
                officerId:   $request->input('officer_id'),
                title:       $request->input('title'),
                description: $request->input('description'),
                type:        $request->input('type'),
            ));
            return redirect()->route('reports.index')->with('success', 'Parte registrado exitosamente.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function show(string $id)
    {
        $entity = $this->reportRepository->findById(ReportId::fromString($id));
        if (!$entity) {
            return redirect()->route('reports.index')->with('error', 'Reporte no encontrado.');
        }
        $report = $this->reportToArray($entity);
        return view('reports.show', compact('report'));
    }

    public function approve(string $id)
    {
        try {
            $this->approveHandler->handle(new ApproveReportCommand($id));
            return back()->with('success', 'Reporte aprobado.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function close(Request $request, string $id)
    {
        try {
            $this->closeHandler->handle(new CloseReportCommand($id, $request->input('closing_notes')));
            return redirect()->route('reports.index')->with('success', 'Reporte cerrado correctamente.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function reject(Request $request, string $id)
    {
        try {
            $entity = $this->reportRepository->findById(ReportId::fromString($id));
            $entity->reject($request->input('reason'));
            $this->reportRepository->save($entity);
            return back()->with('success', 'Reporte rechazado.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
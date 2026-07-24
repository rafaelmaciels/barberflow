@extends('layouts.app') 
@section('title', 'Dashboard') 
@section('content')

<!-- Wrapper Mobile First Flexbox para Reordenação -->
<div class="d-flex flex-column">

    <!-- Visão Geral -->
    <div class="row mb-4 order-2 order-lg-1"> 
        <div class="col-12 mt-4 mt-lg-0"> 
            <h2 class="fw-bold text-primary mb-0"><i class="fa-solid fa-chart-line me-2"></i> Visão Geral</h2> 
            <p class="text-muted">Bem-vindo de volta! Aqui está o resumo da sua barbearia hoje.</p> 
        </div>
    </div> 
    
    <!-- Cards de Resumo -->
    <div class="row g-4 mb-4 order-3 order-lg-2"> 
        <!-- Agendamentos Hoje --> 
        <div class="col-xl-3 col-sm-6"> 
            <div class="card shadow-sm border-0 rounded-4 overflow-hidden h-100"> 
                <div class="card-body p-4 position-relative"> 
                    <div class="d-flex justify-content-between align-items-center mb-3"> 
                        <div class="text-muted fw-semibold uppercase tracking-wider small">Agendamentos (Hoje)</div> 
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;"> 
                            <i class="fa-solid fa-calendar-day fs-5"></i> 
                        </div> 
                    </div> 
                    <h2 class="fw-bold mb-1" id="stat-total-agendamentos">{{ $totalAgendamentosHoje }}</h2> 
                    <p class="text-success small mb-0"><i class="fa-solid fa-check me-1"></i> <span id="stat-agendamentos-concluidos">{{ $agendamentosConcluidos }}</span> concluídos</p> 
                </div> 
                <div class="bg-primary" style="height: 4px; width: 100%;"></div> 
            </div> 
        </div> 
        <!-- Receita Mensal --> 
        <div class="col-xl-3 col-sm-6"> 
            <div class="card shadow-sm border-0 rounded-4 overflow-hidden h-100"> 
                <div class="card-body p-4 position-relative"> 
                    <div class="d-flex justify-content-between align-items-center mb-3"> 
                        <div class="text-muted fw-semibold uppercase tracking-wider small">Receita (Mês)</div> 
                        <div class="bg-success bg-opacity-10 text-success rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;"> 
                            <i class="fa-solid fa-arrow-trend-up fs-5"></i> 
                        </div> 
                    </div> 
                    <h2 class="fw-bold mb-1" id="stat-receita-mensal">R$ {{ number_format($receitaMensal, 2, ',', '.') }}</h2> 
                    <p class="text-muted small mb-0">Entradas brutas no mês atual</p> 
                </div> 
                <div class="bg-success" style="height: 4px; width: 100%;"></div> 
            </div> 
        </div> 
        <!-- Despesa Mensal --> 
        <div class="col-xl-3 col-sm-6"> 
            <div class="card shadow-sm border-0 rounded-4 overflow-hidden h-100"> 
                <div class="card-body p-4 position-relative"> 
                    <div class="d-flex justify-content-between align-items-center mb-3"> 
                        <div class="text-muted fw-semibold uppercase tracking-wider small">Despesas (Mês)</div> 
                        <div class="bg-danger bg-opacity-10 text-danger rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;"> 
                            <i class="fa-solid fa-arrow-trend-down fs-5"></i> 
                        </div> 
                    </div> 
                    <h2 class="fw-bold mb-1" id="stat-despesa-mensal">R$ {{ number_format($despesaMensal, 2, ',', '.') }}</h2> 
                    <p class="text-muted small mb-0">Saídas e custos no mês atual</p> 
                </div> 
                <div class="bg-danger" style="height: 4px; width: 100%;"></div> 
            </div> 
        </div> 
        <!-- Lucro Líquido --> 
        <div class="col-xl-3 col-sm-6"> 
            <div class="card shadow-sm border-0 rounded-4 overflow-hidden h-100"> 
                <div class="card-body p-4 position-relative"> 
                    <div class="d-flex justify-content-between align-items-center mb-3"> 
                        <div class="text-muted fw-semibold uppercase tracking-wider small">Lucro Líquido (Mês)</div> 
                        <div class="bg-info bg-opacity-10 text-info rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;"> 
                            <i class="fa-solid fa-sack-dollar fs-5"></i> 
                        </div> 
                    </div> 
                    <h2 class="fw-bold mb-1 {{ $lucroMensal < 0 ? 'text-danger' : 'text-info' }}" id="stat-lucro-mensal">R$ {{ number_format($lucroMensal, 2, ',', '.') }}</h2> 
                    <p class="text-muted small mb-0">Receitas - Despesas</p> 
                </div> 
                <div class="bg-info" style="height: 4px; width: 100%;"></div> 
            </div> 
        </div> 
    </div>

    <!-- Fila de Atendimento (Ao Vivo) -->
    <div class="row mb-5 order-1 order-lg-3">
        <div class="col-12">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header border-0 pt-4 pb-0 px-4 bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0 text-primary">
                            <i class="fa-solid fa-people-arrows me-2"></i> Fila de Atendimento (Hoje)
                        </h5>
                        <span class="badge bg-primary rounded-pill px-3 py-2" id="stat-fila-aguardando">{{ $filaAtendimentos->count() }} aguardando</span>
                    </div>
                </div>
                <div class="card-body p-4">
                    @if($filaAtendimentos->isEmpty())
                        <div class="text-center text-muted py-4">
                            <i class="fa-solid fa-mug-hot fa-3x mb-3 opacity-50"></i>
                            <p class="mb-0">Nenhum cliente na fila de espera para hoje.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="live-queue-table">
                                <thead class="table-light">
                                    <tr>
                                        <th>Cliente</th>
                                        <th>Serviço</th>
                                        <th>Horário</th>
                                        <th width="50"></th>
                                        <th width="200">Status</th>
                                        <th>Profissional</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($filaAtendimentos as $apt)
                                        <tr id="queue-row-{{ $apt->id }}">
                                            <td class="fw-semibold">
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">
                                                        {{ substr($apt->cliente_nome, 0, 1) }}
                                                    </div>
                                                    {{ $apt->cliente_nome }}
                                                </div>
                                            </td>
                                            <td>{{ $apt->service->nome }}</td>
                                            <td>
                                                <h5 class="fw-bold text-primary mb-0">{{ \Carbon\Carbon::parse($apt->hora)->format('H:i') }}</h5>
                                            </td>
                                            <td>
                                                @php
                                                    $nomeBarbeiro = $apt->barber->nome ?? 'nossa equipe';
                                                    $nomeServico = $apt->service->nome ?? 'o servico';
                                                    $msg = "Olá, {$apt->cliente_nome}! Seu agendamento está confirmado para o dia " . \Carbon\Carbon::parse($apt->data)->format('d/m/Y') . " às " . substr($apt->hora, 0, 5) . " na BarberFlow. Barbeiro: {$nomeBarbeiro} | Serviço: {$nomeServico}.";
                                                    $num = preg_replace('/[^0-9]/', '', (string)$apt->cliente_whatsapp);
                                                    if(strlen($num) <= 11 && strlen($num) >= 10) {
                                                        $num = '55' . $num;
                                                    }
                                                    $waLink = "https://wa.me/{$num}?text=" . urlencode($msg);
                                                @endphp
                                                <a href="{{ $waLink }}" target="_blank" class="btn btn-sm btn-success rounded-circle shadow-sm" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;" title="Confirmar pelo WhatsApp">
                                                    <i class="fa-brands fa-whatsapp"></i>
                                                </a>
                                            </td>
                                            <td>
                                                <select class="form-select form-select-sm status-select fw-semibold" data-id="{{ $apt->id }}" data-barber-id="{{ $apt->barber_id }}">
                                                    <option value="agendado" {{ $apt->status == 'agendado' ? 'selected' : '' }}>Agendado (Aguardando)</option>
                                                    <option value="em_atendimento" {{ $apt->status == 'em_atendimento' ? 'selected' : '' }}>Em Atendimento</option>
                                                    <option value="concluido" {{ $apt->status == 'concluido' ? 'selected' : '' }}>Atendido (Concluído)</option>
                                                    <option value="cancelado" {{ $apt->status == 'cancelado' ? 'selected' : '' }}>Cliente Cancelou</option>
                                                    <option value="remarcado" {{ $apt->status == 'remarcado' ? 'selected' : '' }}>Remarcado</option>
                                                </select>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary-subtle">
                                                    <i class="fa-solid fa-scissors me-1"></i> {{ explode(' ', trim($apt->barber->nome))[0] }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Sessão de Detalhes -->
    <div class="row g-4 order-4"> 
        <!-- Últimos Agendamentos --> 
        <div class="col-lg-8"> 
            <div class="card shadow-sm border-0 rounded-4 h-100"> 
                <div class="card-header border-0 pt-4 pb-0 px-4"> 
                    <div class="d-flex justify-content-between align-items-center"> 
                        <h5 class="fw-bold mb-0"><i class="fa-solid fa-clock-rotate-left text-primary me-2"></i> Últimos Agendamentos</h5> 
                        <a href="{{ route('appointments.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Ver Todos</a> 
                    </div> 
                </div> 
                <div class="card-body p-4"> 
                    @if($recentAppointments->isEmpty()) 
                        <div class="text-center text-muted py-4"> 
                            <i class="fa-regular fa-calendar-xmark fa-3x mb-3 opacity-50"></i> 
                            <p>Nenhum agendamento registrado ainda.</p> 
                        </div> 
                    @else 
                        <div class="table-responsive"> 
                            <table class="table table-hover align-middle mb-0"> 
                                <thead class="table-light"> 
                                    <tr> 
                                        <th>Cliente</th> 
                                        <th>Serviço</th> 
                                        <th>Profissional</th> 
                                        <th>Data/Hora</th> 
                                        <th>Status</th> 
                                    </tr> 
                                </thead> 
                                <tbody> 
                                    @foreach($recentAppointments as $apt) 
                                        <tr> 
                                            <td class="fw-semibold">{{ $apt->cliente_nome }}</td> 
                                            <td>{{ $apt->service->nome }}</td> 
                                            <td>{{ $apt->barber->nome }}</td> 
                                            <td> 
                                                <span class="d-block">{{ \Carbon\Carbon::parse($apt->data)->format('d/m/Y') }}</span> 
                                                <span class="small text-muted">{{ \Carbon\Carbon::parse($apt->hora)->format('H:i') }}</span> 
                                            </td> 
                                            <td> 
                                                @if($apt->status == 'agendado') 
                                                    <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1 rounded-pill"><i class="fa-solid fa-calendar-check me-1"></i> Agendado</span> 
                                                @elseif($apt->status == 'concluido') 
                                                    <span class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded-pill"><i class="fa-solid fa-check-double me-1"></i> Concluído</span> 
                                                @else 
                                                    <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1 rounded-pill"><i class="fa-solid fa-xmark me-1"></i> Cancelado</span> 
                                                @endif 
                                            </td> 
                                        </tr> 
                                    @endforeach 
                                </tbody> 
                            </table> 
                        </div> 
                    @endif 
                </div> 
            </div> 
        </div> 
        
        <!-- Sidebar Dashboard --> 
        <div class="col-lg-4"> 
            <!-- Status Profissionais (OCULTO NO MOBILE) --> 
            <div class="card shadow-sm border-0 rounded-4 mb-4 bg-primary text-white d-none d-lg-block" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);"> 
                <div class="card-body p-4 d-flex flex-column justify-content-center text-center"> 
                    <div class="mb-4"> 
                        <i class="fa-solid fa-users fa-4x opacity-75"></i> 
                    </div> 
                    <h1 class="display-4 fw-bold mb-2">{{ $totalBarbeirosAtivos }}</h1> 
                    <h4 class="fw-light mb-4">Profissionais Ativos</h4> 
                    <p class="small opacity-75 mb-0">Sua equipe configurada e pronta para os atendimentos desta semana.</p> 
                    <div class="mt-4 pt-4 border-top border-light border-opacity-25"> 
                        <a href="{{ route('barbers.index') }}" class="btn btn-light text-primary rounded-pill fw-bold px-4 shadow-sm"> Gerenciar Equipe </a> 
                    </div> 
                </div> 
            </div> 
            
            <!-- TV Recepção --> 
            <div class="card shadow-sm border-0 rounded-4"> 
                <div class="card-header border-0 pt-4 pb-0 px-4"> 
                    <h5 class="fw-bold mb-0"><i class="fa-brands fa-youtube text-danger me-2"></i> TV da Recepção</h5> 
                </div> 
                <div class="card-body p-4"> 
                    <form action="{{ route('dashboard.youtube') }}" method="POST"> 
                        @csrf 
                        <div class="mb-3"> 
                            <label class="form-label text-muted small fw-semibold">Link do Vídeo (YouTube)</label> 
                            <div class="input-group"> 
                                <input type="url" name="youtube_link" class="form-control form-control-sm" placeholder="https://youtube.com/watch?v=..." value="{{ $youtubeLink }}"> 
                                <button type="submit" class="btn btn-primary btn-sm">Salvar</button> 
                            </div> 
                            <div class="form-text small">Cole o link para exibir na tela de chamadas.</div> 
                        </div> 
                    </form> 
                    <div class="d-grid mt-3"> 
                        <a href="{{ route('queue.index') }}" target="_blank" class="btn btn-outline-secondary btn-sm rounded-pill py-2"><i class="fa-solid fa-tv me-1"></i> Abrir Tela da TV</a> 
                    </div> 
                </div> 
            </div> 
        </div> 
    </div>

</div> <!-- Fechamento Wrapper Mobile First -->

<style> 
.uppercase { text-transform: uppercase; } 
.tracking-wider { letter-spacing: 0.05em; }
.queue-row-item { transition: all 0.2s ease-in-out; }
.queue-row-item:hover { background-color: #f8f9fa; }
/* Time badge in modal */
.time-slot { cursor: pointer; transition: all 0.2s; }
.time-slot:hover { transform: translateY(-2px); }
.time-slot.selected { background-color: #0d6efd !important; color: white !important; border-color: #0d6efd !important; }
</style>

<!-- Modal Remarcação -->
<div class="modal fade" id="rescheduleModal" tabindex="-1" aria-labelledby="rescheduleModalLabel" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 shadow-lg">
      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title fw-bold text-primary" id="rescheduleModalLabel"><i class="fa-solid fa-calendar-day me-2"></i>Remarcar Atendimento</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        
        <div class="mb-4">
            <label class="form-label fw-bold text-secondary mb-2">Nova Data</label>
            <input type="date" class="form-control form-control-lg bg-light border-0 shadow-sm" id="reschedule-date" min="{{ date('Y-m-d') }}">
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold text-secondary mb-2">Horários Disponíveis</label>
            <div id="reschedule-times-container" class="d-flex flex-wrap gap-2">
                <div class="text-muted small w-100"><i class="fa-solid fa-circle-info me-1"></i> Selecione uma data primeiro para ver os horários.</div>
            </div>
        </div>

        <div id="reschedule-loading" class="text-center py-3 d-none">
            <div class="spinner-border text-primary spinner-border-sm" role="status">
                <span class="visually-hidden">Carregando...</span>
            </div>
            <span class="ms-2 small text-muted">Buscando horários...</span>
        </div>

      </div>
      <div class="modal-footer border-0 pt-0">
        <button type="button" class="btn btn-light rounded-pill px-4 fw-semibold" id="btn-cancel-reschedule" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" id="btn-confirm-reschedule" disabled>Confirmar</button>
      </div>
    </div>
  </div>
</div>

<script src="{{ asset('js/dashboard.js') }}?v={{ filemtime(public_path('js/dashboard.js')) }}"></script>
@endsection

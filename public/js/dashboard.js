document.addEventListener('DOMContentLoaded', function() {
    const statusSelects = document.querySelectorAll('.status-select');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    // Reschedule Modal Elements
    let rescheduleModal = null;
    const dateInput = document.getElementById('reschedule-date');
    const timesContainer = document.getElementById('reschedule-times-container');
    const loadingSpinner = document.getElementById('reschedule-loading');
    const btnConfirm = document.getElementById('reschedule-confirm') || document.getElementById('btn-confirm-reschedule');
    const btnCancel = document.getElementById('btn-cancel-reschedule');
    
    let currentRescheduleState = {
        appointmentId: null,
        barberId: null,
        selectElement: null,
        oldValue: null,
        selectedTime: null
    };

    statusSelects.forEach(select => {
        // Store old value in case of cancellation
        select.dataset.oldValue = select.value;
        
        select.addEventListener('change', function() {
            const appointmentId = this.getAttribute('data-id');
            const barberId = this.getAttribute('data-barber-id');
            const newStatus = this.value;
            const row = document.getElementById('queue-row-' + appointmentId);
            const selectElement = this;
            const oldValue = this.dataset.oldValue;
            
            // Define classes based on status for quick UI feedback
            const statusClasses = {
                'agendado': '',
                'em_atendimento': 'table-warning',
                'concluido': 'table-success',
                'remarcado': 'table-info',
                'cancelado': 'table-danger'
            };

            const sendStatusUpdate = (paymentMethod = null, novaData = null, novaHora = null) => {
                selectElement.disabled = true;
                if(row && newStatus !== 'remarcado') { // remarcado doesn't change color until done
                    row.classList.remove('table-warning', 'table-success', 'table-info', 'table-danger');
                    if (statusClasses[newStatus]) {
                        row.classList.add(statusClasses[newStatus]);
                    }
                }

                const bodyData = { status: newStatus };
                if (paymentMethod) {
                    bodyData.forma_pagamento = paymentMethod;
                }
                if (novaData && novaHora) {
                    bodyData.data = novaData;
                    bodyData.hora = novaHora;
                }

                fetch(`/appointments/${appointmentId}/status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(bodyData)
                })
                .then(response => {
                    if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: data.message,
                            showConfirmButton: false,
                            timer: 3000
                        });
                        
                        selectElement.dataset.oldValue = newStatus; // update success old value

                        // Se foi concluído, cancelado, ou REMARCADO esmaece e oculta a linha imediatamente
                        if (newStatus === 'concluido' || newStatus === 'cancelado' || newStatus === 'remarcado') {
                            if(row) {
                                row.style.transition = 'opacity 0.5s ease';
                                row.style.opacity = '0';
                                setTimeout(() => row.remove(), 500);
                            }
                        } else {
                            selectElement.disabled = false;
                        }

                        // Atualiza as métricas do painel
                        fetch('/dashboard/stats?t=' + new Date().getTime(), { headers: { 'Cache-Control': 'no-cache', 'Pragma': 'no-cache' }})
                            .then(res => res.json())
                            .then(stats => {
                                if(document.getElementById('stat-total-agendamentos')) {
                                    document.getElementById('stat-total-agendamentos').innerText = stats.totalAgendamentosHoje;
                                    document.getElementById('stat-agendamentos-concluidos').innerText = stats.agendamentosConcluidos;
                                    document.getElementById('stat-receita-mensal').innerText = 'R$ ' + stats.receitaMensal;
                                    document.getElementById('stat-despesa-mensal').innerText = 'R$ ' + stats.despesaMensal;
                                    
                                    const lucroEl = document.getElementById('stat-lucro-mensal');
                                    lucroEl.innerText = 'R$ ' + stats.lucroMensal;
                                    lucroEl.className = 'fw-bold mb-1 ' + stats.lucroColorClass;
                                    
                                    document.getElementById('stat-fila-aguardando').innerText = stats.filaAguardando + ' aguardando';
                                }
                            }).catch(err => console.error('Erro ao buscar stats:', err));
                    } else {
                        selectElement.value = selectElement.dataset.oldValue; // revert
                        Swal.fire('Erro', data.message || 'Ocorreu um erro ao atualizar o status.', 'error');
                    }
                })
                .catch(error => {
                    selectElement.value = selectElement.dataset.oldValue; // revert
                    Swal.fire('Erro', 'Ocorreu um erro de conexão ao atualizar o status.', 'error');
                    if(row) row.style.backgroundColor = 'inherit';
                });
            };

            if (newStatus === 'concluido') {
                Swal.fire({
                    title: 'Forma de Pagamento',
                    text: 'Selecione a forma de pagamento utilizada pelo cliente:',
                    icon: 'question',
                    input: 'select',
                    inputOptions: {
                        'Pix': 'Pix',
                        'Crédito': 'Cartão de Crédito',
                        'Débito': 'Cartão de Débito',
                        'Espécie': 'Dinheiro (Espécie)'
                    },
                    inputPlaceholder: 'Selecione...',
                    showCancelButton: true,
                    confirmButtonText: 'Confirmar Fechamento',
                    cancelButtonText: 'Cancelar',
                    inputValidator: (value) => {
                        return new Promise((resolve) => {
                            if (value !== '') resolve();
                            else resolve('Você precisa selecionar uma forma de pagamento.');
                        });
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        sendStatusUpdate(result.value);
                    } else {
                        selectElement.value = oldValue; // revert
                    }
                });
            } else if (newStatus === 'remarcado') {
                if (!rescheduleModal) {
                    rescheduleModal = new bootstrap.Modal(document.getElementById('rescheduleModal'));
                }
                
                // Setup and Open Reschedule Modal
                currentRescheduleState = {
                    appointmentId: appointmentId,
                    barberId: barberId,
                    selectElement: selectElement,
                    oldValue: oldValue,
                    selectedTime: null
                };
                
                dateInput.value = '';
                timesContainer.innerHTML = '<div class="text-muted small w-100"><i class="fa-solid fa-circle-info me-1"></i> Selecione uma data primeiro para ver os horários.</div>';
                btnConfirm.disabled = true;
                
                rescheduleModal.show();
            } else {
                sendStatusUpdate();
            }
        });
    });

    // Handle Reschedule Date Change
    if(dateInput) {
        dateInput.addEventListener('change', function() {
            const date = this.value;
            if(!date) return;
            
            timesContainer.classList.add('d-none');
            loadingSpinner.classList.remove('d-none');
            btnConfirm.disabled = true;
            currentRescheduleState.selectedTime = null;

            fetch(`/api/available-times?date=${date}&barber_id=${currentRescheduleState.barberId}`)
                .then(res => res.json())
                .then(times => {
                    loadingSpinner.classList.add('d-none');
                    timesContainer.classList.remove('d-none');
                    timesContainer.innerHTML = '';

                    if(times.length === 0) {
                        timesContainer.innerHTML = '<div class="alert alert-warning w-100 mb-0 py-2 small"><i class="fa-solid fa-triangle-exclamation me-1"></i> Não há horários disponíveis para esta data.</div>';
                        return;
                    }

                    times.forEach(time => {
                        const badge = document.createElement('span');
                        badge.className = 'badge border border-secondary text-secondary py-2 px-3 time-slot fs-6';
                        badge.textContent = time;
                        badge.onclick = function() {
                            // Clear others
                            document.querySelectorAll('.time-slot').forEach(el => el.classList.remove('selected'));
                            this.classList.add('selected');
                            currentRescheduleState.selectedTime = time;
                            btnConfirm.disabled = false;
                        };
                        timesContainer.appendChild(badge);
                    });
                })
                .catch(err => {
                    loadingSpinner.classList.add('d-none');
                    timesContainer.classList.remove('d-none');
                    timesContainer.innerHTML = '<div class="text-danger small w-100">Erro ao buscar horários.</div>';
                });
        });
    }

    // Handle Reschedule Modal Buttons
    if(btnCancel) {
        btnCancel.addEventListener('click', function() {
            if(currentRescheduleState.selectElement) {
                currentRescheduleState.selectElement.value = currentRescheduleState.oldValue;
            }
        });
    }
    
    // modal dismiss (clicking outside or X)
    document.getElementById('rescheduleModal').addEventListener('hidden.bs.modal', function () {
        if(!currentRescheduleState.selectedTime && currentRescheduleState.selectElement) {
             currentRescheduleState.selectElement.value = currentRescheduleState.oldValue;
        }
    });

    if(btnConfirm) {
        btnConfirm.addEventListener('click', function() {
            const novaData = dateInput.value;
            const novaHora = currentRescheduleState.selectedTime;
            
            if(!novaData || !novaHora) return;
            
            rescheduleModal.hide();
            
            const selectElement = currentRescheduleState.selectElement;
            const appointmentId = currentRescheduleState.appointmentId;
            const row = document.getElementById('queue-row-' + appointmentId);
            
            selectElement.disabled = true;
            
            const bodyData = { 
                status: 'remarcado',
                data: novaData,
                hora: novaHora
            };

            fetch(`/appointments/${appointmentId}/status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(bodyData)
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Agendamento remarcado!', showConfirmButton: false, timer: 3000 });
                    if(row) {
                        row.style.transition = 'opacity 0.5s ease';
                        row.style.opacity = '0';
                        setTimeout(() => row.remove(), 500);
                    }
                    
                    // Atualiza métricas
                    fetch('/dashboard/stats?t=' + new Date().getTime(), { headers: { 'Cache-Control': 'no-cache', 'Pragma': 'no-cache' }})
                        .then(r => r.json())
                        .then(stats => {
                            if(document.getElementById('stat-fila-aguardando')) {
                                document.getElementById('stat-fila-aguardando').innerText = stats.filaAguardando + ' aguardando';
                                document.getElementById('stat-total-agendamentos').innerText = stats.totalAgendamentosHoje;
                            }
                        });
                } else {
                    selectElement.disabled = false;
                    selectElement.value = currentRescheduleState.oldValue;
                    Swal.fire('Erro', data.message || 'Erro ao remarcar.', 'error');
                }
            })
            .catch(err => {
                selectElement.disabled = false;
                selectElement.value = currentRescheduleState.oldValue;
                Swal.fire('Erro', 'Ocorreu um erro na conexão.', 'error');
            });
        });
    }
});

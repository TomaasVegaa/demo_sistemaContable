document.addEventListener('DOMContentLoaded', function () {
  // Sidebar Toggler
  const sidebarCollapse = document.getElementById('sidebarCollapse');
  const sidebar = document.getElementById('sidebar');
  const content = document.getElementById('content');

  if (sidebarCollapse && sidebar && content) {
    sidebarCollapse.addEventListener('click', function () {
      sidebar.classList.toggle('active');
      content.classList.toggle('active');
    });
  }

  // Dashboard Charts
  const cashChartEl = document.getElementById('cashFlowChart');
  if (cashChartEl) {
    const ctx = cashChartEl.getContext('2d');
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
        datasets: [
          {
            label: 'Ingresos Confimed',
            data: [1500000, 1850000, 2200000, 2100000, 2450000, 2900000],
            borderColor: '#0f4c81',
            backgroundColor: 'rgba(15, 76, 129, 0.05)',
            fill: true,
            tension: 0.4,
            borderWidth: 3
          },
          {
            label: 'Ingresos Laboratorio',
            data: [800000, 950000, 1100000, 1050000, 1300000, 1550000],
            borderColor: '#00a896',
            backgroundColor: 'rgba(0, 168, 150, 0.05)',
            fill: true,
            tension: 0.4,
            borderWidth: 3
          }
        ]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            position: 'top',
            labels: {
              font: {
                family: 'Outfit'
              }
            }
          }
        },
        scales: {
          y: {
            grid: {
              color: 'rgba(0,0,0,0.03)'
            },
            ticks: {
              font: {
                family: 'Outfit'
              },
              callback: function(value) {
                return '$' + value.toLocaleString('es-AR');
              }
            }
          },
          x: {
            grid: {
              display: false
            },
            ticks: {
              font: {
                family: 'Outfit'
              }
            }
          }
        }
      }
    });
  }

  const paymentMethodsChartEl = document.getElementById('paymentMethodsChart');
  if (paymentMethodsChartEl) {
    const ctx = paymentMethodsChartEl.getContext('2d');
    new Chart(ctx, {
      type: 'doughnut',
      data: {
        labels: ['Efectivo', 'Transferencia', 'Tarj. Débito', 'Tarj. Crédito'],
        datasets: [{
          data: [25, 45, 20, 10],
          backgroundColor: ['#2ec4b6', '#0f4c81', '#00a896', '#ffb703'],
          borderWidth: 0
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            position: 'bottom',
            labels: {
              font: {
                family: 'Outfit'
              }
            }
          }
        },
        cutout: '70%'
      }
    });
  }

  // Simulation of ARCA Billing Connection
  const btnSubmitFactura = document.getElementById('btnSubmitFactura');
  if (btnSubmitFactura) {
    btnSubmitFactura.addEventListener('click', function(e) {
      e.preventDefault();
      
      const form = document.getElementById('formFactura');
      if (!form.checkValidity()) {
        form.reportValidity();
        return;
      }

      // Hide form contents, show loader inside modal
      const modalBody = document.querySelector('#modalNuevaFactura .modal-body');
      const originalBodyContent = modalBody.innerHTML;

      // ARCA Simulation HTML
      modalBody.innerHTML = `
        <div class="arca-connection text-center">
          <div class="pulse-loader">
            <i class="bi bi-broadcast"></i>
          </div>
          <h5 class="fw-bold" id="arca-status-title">Conectando con Servidores de ARCA...</h5>
          <p class="text-muted" id="arca-status-desc">Iniciando protocolo de Web Service de Facturación Electrónica</p>
          <div class="progress w-75 mt-3" style="height: 6px;">
            <div id="arca-progress-bar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: 10%"></div>
          </div>
        </div>
      `;

      // Remove trigger footer buttons during submission
      const modalFooter = document.querySelector('#modalNuevaFactura .modal-footer');
      modalFooter.style.display = 'none';

      // Execution steps
      const steps = [
        { percentage: 35, title: 'Autenticando certificado fiscal...', desc: 'Validando alias WSAA y Token de acceso CONFIMED...' },
        { percentage: 70, title: 'Obteniendo número de comprobante...', desc: 'Consultando último número autorizado para Punto de Venta 0002...' },
        { percentage: 90, title: 'Firmando comprobante contable...', desc: 'Enviando información impositiva del comprobante...' },
        { percentage: 100, title: '¡Comprobante Autorizado por ARCA!', desc: 'Generando CAE e insertando código QR oficial en PDF...' }
      ];

      let currentStep = 0;
      const interval = setInterval(() => {
        if (currentStep < steps.length) {
          const step = steps[currentStep];
          document.getElementById('arca-status-title').textContent = step.title;
          document.getElementById('arca-status-desc').textContent = step.desc;
          document.getElementById('arca-progress-bar').style.width = step.percentage + '%';
          
          if (step.percentage === 100) {
            // Icon transition
            const loaderIcon = document.querySelector('.pulse-loader i');
            loaderIcon.className = 'bi bi-check-circle-fill text-success';
            document.querySelector('.pulse-loader').style.background = 'rgba(46, 196, 182, 0.1)';
            
            clearInterval(interval);
            
            setTimeout(() => {
              // Add row dynamically to table (simulation)
              const tableBody = document.querySelector('#invoicesTable tbody');
              if (tableBody) {
                const client = document.getElementById('selectCliente').options[document.getElementById('selectCliente').selectedIndex].text;
                const total = document.getElementById('inputMonto').value;
                const tipo = document.getElementById('selectTipo').value;
                const num = '0002-0000' + Math.floor(Math.random() * 9000 + 1000);
                const today = new Date().toLocaleDateString('es-AR');
                
                const newRow = document.createElement('tr');
                newRow.innerHTML = `
                  <td><strong>${num}</strong></td>
                  <td>${tipo}</td>
                  <td>${client}</td>
                  <td>${today}</td>
                  <td>$${parseFloat(total).toLocaleString('es-AR', {minimumFractionDigits: 2})}</td>
                  <td><span class="badge-status success"><i class="bi bi-shield-check"></i> Autorizada (ARCA)</span></td>
                  <td>
                    <button class="btn btn-sm btn-outline-primary" title="Imprimir PDF"><i class="bi bi-printer"></i></button>
                    <button class="btn btn-sm btn-outline-secondary" title="Detalles"><i class="bi bi-eye"></i></button>
                  </td>
                `;
                tableBody.insertBefore(newRow, tableBody.firstChild);
              }

              // Close modal
              const modalElement = document.getElementById('modalNuevaFactura');
              const modalInstance = bootstrap.Modal.getOrCreateInstance(modalElement);
              modalInstance.hide();

              // Reset modal
              setTimeout(() => {
                modalBody.innerHTML = originalBodyContent;
                modalFooter.style.display = 'flex';
              }, 500);

            }, 400);
          }
          currentStep++;
        }
      }, 300);

    });
  }

  // Demo Notification Helper
  window.showNotification = function(title, text, type = 'success') {
    const toastContainer = document.getElementById('toastContainer');
    if (!toastContainer) return;
    
    const toastId = 'toast-' + Date.now();
    const bgClass = type === 'success' ? 'bg-success' : (type === 'danger' ? 'bg-danger' : 'bg-warning');
    const textClass = type === 'warning' ? 'text-dark' : 'text-white';
    
    const toastHtml = `
      <div id="${toastId}" class="toast align-items-center ${bgClass} ${textClass} border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
          <div class="toast-body">
            <strong>${title}</strong><br>${text}
          </div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
      </div>
    `;
    
    toastContainer.insertAdjacentHTML('beforeend', toastHtml);
    const toastEl = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastEl, { delay: 4000 });
    toast.show();
    
    toastEl.addEventListener('hidden.bs.toast', () => {
      toastEl.remove();
    });
  }
});

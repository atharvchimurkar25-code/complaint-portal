document.addEventListener('DOMContentLoaded', () => {
  const ctx = document.getElementById('statusChart');
  if (!ctx) return;

  const data = window.DASHBOARD_STATS || { open: 0, progress: 0, closed: 0 };

  new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: ['Open', 'In Progress', 'Closed'],
      datasets: [
        {
          data: [data.open, data.progress, data.closed],
          backgroundColor: ['#ffc107', '#0d6efd', '#198754'],
          borderWidth: 1,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: 'bottom',
          labels: {
            boxWidth: 12,
            padding: 16,
          },
        },
        tooltip: {
          callbacks: {
            label: (context) => {
              const label = context.label || '';
              const value = context.parsed || 0;
              return `${label}: ${value}`;
            },
          },
        },
      },
      cutout: '65%',
    },
  });
});

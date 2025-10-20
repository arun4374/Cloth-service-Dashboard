//   timeline chart 
const data1 = {
    labels: ['Fabric Issues', 'Fit Problems', 'Trim Defects', 'Stitching Defects', 'Others'],
    datasets: [{
      label: 'Rejection Percentage',
      color:'#ffffff',
      data: [30, 25, 15, 20, 10],
      borderColor: 'rgba(255, 99, 132, 1)',
      backgroundColor: 'rgba(255, 99, 132, 0.5)',
      pointStyle: 'circle',
      pointRadius: 10,
      pointHoverRadius: 15,
      fill: true,
      tension: 0.4
    }]
  };

  const config1 = {
    type: 'line',
    data: data1,
    options: {
      responsive: true,
      plugins: {
        legend: {
          position: 'top',
        },
        title: {
          display: true,
          text: 'Rework & Rejection Analysis (Line Chart)',
          color:'#ffffff'
        }
      },
      scales: {
        x: {
          title: {
            display: true,
            text: 'Rejection Reason',
            color:'#ffffff',
            font: {
              size: 14,
              weight: 'bold'
            }
          }
        },
        y: {
          beginAtZero: true,
          title: {
            display: true,
            text: 'Percentage (%)',
            font: {
              size: 14,
              weight: 'bold'
            }
          }
        }
      }
  }
  };

  new Chart(document.getElementById('linechart'), config1);


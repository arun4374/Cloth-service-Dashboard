// Buyer-Wise Sample chart 

const data2 = {
    labels: ['Buyer A', 'Buyer B', 'Buyer C', 'Buyer D','Buyer E'],
    datasets: [
      {
        label: 'Target Lead Time',
        data: [10, 11.5, 8, 15, 10],
        backgroundColor: 'rgba(54, 162, 235, 0.5)'
      },
      {
        label: 'Actual Lead Time',
        data: [11.5, 13, 10, 19, 11],
        backgroundColor: 'rgba(255, 206, 86, 0.5)'
      }
    ],
    legend: {
      position: 'top'
    }
  };

  const config2 = {
    type: 'bar',
    data: data2,
    options: {
      responsive: true,
      plugins: {
        title: {
          display: true,
          text: 'Lead Time Analysis: Target VS Actual',
          color:'#ffffff'
        },
        legend: {
          position: 'top'
        }
      },
      scales: {
        x: {
          title: {
            display: true,
            text: 'Buyers',
            color:'#ffffff'
          },
          stacked: false
        },
        y: {
          title: {
            display: true,
            text: 'Lead Time (Days)',
            color:'#ffffff'
          },
          beginAtZero: true
        }
      }
    }
  };

  new Chart(document.getElementById('leadchart'), config2);
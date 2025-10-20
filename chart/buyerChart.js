// Buyer-Wise Sample chart 

const data3 = {
  labels: ['Buyer A', 'Buyer B', 'Buyer C', 'Buyer D','Buyer E'],
    datasets: [
      {
        label: 'Sample Requests',
        data: [50, 40, 60, 55, 45],
        backgroundColor: 'rgba(255, 99, 132, 0.7)'
      },
      {
        label: 'Approved Samples',
        data: [40, 30, 50, 45, 35],
        backgroundColor: 'rgba(54, 162, 235, 0.7)',
      },
      {
        label: 'Delayed Feedback',
        data: [10, 15, 8, 12, 10],
        backgroundColor: 'rgba(75, 192, 192, 0.7)'
      }
    ]
  };

  const config3 = {
    type: 'bar',
    data: data3,
    options: {
      responsive: true,
      plugins: {
        title: {
          display: true,
          text: 'Buyer-Wise Sample Analysis',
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
            text: 'count',
            color:'#ffffff'
          },
          beginAtZero: true
        }
      }
    }
  };

  new Chart(document.getElementById('barChart').getContext('2d'), config3);
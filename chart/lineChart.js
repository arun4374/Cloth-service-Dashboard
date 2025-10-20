

const data = {
  labels: ['Sample Request', 'Fabric Approval', 'Cutting', 'Sewing', 'Finishing', 'Quality Check', 'Dispatch'],
  datasets: [{
    data: [5, 10, 15, 20, 25, 30, 34],
    fill: false,
    borderColor: 'rgb(75, 192, 192)',
    backgroundColor: 'rgb(75, 192, 192)',
    pointStyle: 'circle',
    pointRadius: 10,
    pointHoverRadius: 15,
    tension: 0.1
  }]
};

const config = {
  type: 'line',
  data: data,
  options: {
    responsive: true,
    plugins: {
      legend: {
        position: 'top',
      },
      title: {
        display: true,
        text: 'Sample Timeline Tracker (Gantt Chart)',
        color:'#ffffff'
      }
    },
    scales: {
      x: {
        title: {
          display: true,
          text: 'Timeline',
          color:'#ffffff',
          font: {
            size: 14,
            weight: 'bold',
            
          }
        }
      },
      y: {
        beginAtZero: true,
        title: {
          display: true,
          text: 'Tasks (Days)',
          color:'#ffffff',
          font: {
            size: 14,
            weight: 'bold'
            
          }
        }
      }
    }
}
};
 



new Chart(document.getElementById('timelineChart'), config);
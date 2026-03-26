// charts.js - Chart.js Integration for Progress Visualization

let overallProgressChart = null;

document.addEventListener('DOMContentLoaded', function() {
    initializeCharts();
});

function initializeCharts() {
    const canvas = document.getElementById('overallProgressChart');
    if (canvas) {
        createOverallProgressChart();
    }
}

function createOverallProgressChart() {
    const canvas = document.getElementById('overallProgressChart');
    if (!canvas) return;
    
    const ctx = canvas.getContext('2d');
    
    // Get progress percentage
    const completedTopics = JSON.parse(localStorage.getItem('fingreen_completed_topics') || '[]');
    const totalTopics = 12;
    const progress = (completedTopics.length / totalTopics) * 100;
    
    // Destroy existing chart if it exists
    if (overallProgressChart) {
        overallProgressChart.destroy();
    }
    
    overallProgressChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            datasets: [{
                data: [progress, 100 - progress],
                backgroundColor: ['#1e7b4a', '#e9f7ef'],
                borderWidth: 0,
                cutout: '70%'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `${context.raw.toFixed(1)}%`;
                        }
                    }
                }
            }
        }
    });
}

function updateOverallProgressChart(progress) {
    if (overallProgressChart) {
        overallProgressChart.data.datasets[0].data = [progress, 100 - progress];
        overallProgressChart.update();
    }
}

// Create learning distribution chart (optional)
function createLearningDistributionChart() {
    const canvas = document.getElementById('distributionChart');
    if (!canvas) return;
    
    const ctx = canvas.getContext('2d');
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Budgeting', 'Saving', 'Investing', 'Credit', 'Debt', 'Retirement'],
            datasets: [{
                label: 'Time Spent (hours)',
                data: [4, 3, 6, 2, 5, 3],
                backgroundColor: '#1e7b4a',
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Hours'
                    }
                }
            }
        }
    });
}

// Create monthly progress chart
function createMonthlyProgressChart() {
    const canvas = document.getElementById('monthlyChart');
    if (!canvas) return;
    
    const ctx = canvas.getContext('2d');
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Topics Completed',
                data: [1, 2, 3, 5, 7, 9],
                borderColor: '#1e7b4a',
                backgroundColor: 'rgba(30, 123, 74, 0.1)',
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#1e7b4a',
                pointBorderColor: '#ffffff',
                pointRadius: 6,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Topics Completed'
                    }
                }
            }
        }
    });
}
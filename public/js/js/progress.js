// progress.js - Track User Progress with Local Storage

// Storage keys
const STORAGE_KEYS = {
    COMPLETED_TOPICS: 'fingreen_completed_topics',
    COURSE_PROGRESS: 'fingreen_course_progress',
    LEARNING_HOURS: 'fingreen_learning_hours',
    STREAK: 'fingreen_streak',
    LAST_VISIT: 'fingreen_last_visit'
};

// Initialize progress tracking
document.addEventListener('DOMContentLoaded', function() {
    initProgressTracking();
    updateProgressDisplay();
    updateStreak();
});

// Initialize progress tracking
function initProgressTracking() {
    // Initialize storage if empty
    if (!localStorage.getItem(STORAGE_KEYS.COMPLETED_TOPICS)) {
        localStorage.setItem(STORAGE_KEYS.COMPLETED_TOPICS, JSON.stringify([]));
    }
    
    if (!localStorage.getItem(STORAGE_KEYS.COURSE_PROGRESS)) {
        localStorage.setItem(STORAGE_KEYS.COURSE_PROGRESS, JSON.stringify({}));
    }
    
    if (!localStorage.getItem(STORAGE_KEYS.LEARNING_HOURS)) {
        localStorage.setItem(STORAGE_KEYS.LEARNING_HOURS, '0');
    }
    
    // Initialize topic page progress buttons
    initTopicProgressButtons();
    
    // Initialize course progress buttons
    initCourseProgressButtons();
}

// Update streak based on daily visits
function updateStreak() {
    const lastVisit = localStorage.getItem(STORAGE_KEYS.LAST_VISIT);
    const today = new Date().toDateString();
    
    let streak = parseInt(localStorage.getItem(STORAGE_KEYS.STREAK)) || 0;
    
    if (lastVisit !== today) {
        const yesterday = new Date();
        yesterday.setDate(yesterday.getDate() - 1);
        
        if (lastVisit === yesterday.toDateString()) {
            streak++;
        } else if (lastVisit !== today) {
            streak = 1;
        }
        
        localStorage.setItem(STORAGE_KEYS.STREAK, streak);
        localStorage.setItem(STORAGE_KEYS.LAST_VISIT, today);
    }
    
    // Update streak display
    const streakElement = document.getElementById('streak');
    if (streakElement) {
        streakElement.textContent = `${streak} day${streak !== 1 ? 's' : ''}`;
    }
}

// Mark topic as complete
function markTopicComplete(topicId) {
    let completedTopics = JSON.parse(localStorage.getItem(STORAGE_KEYS.COMPLETED_TOPICS));
    
    if (!completedTopics.includes(topicId)) {
        completedTopics.push(topicId);
        localStorage.setItem(STORAGE_KEYS.COMPLETED_TOPICS, JSON.stringify(completedTopics));
        
        // Add learning hours (simulate 1 hour per topic)
        let hours = parseInt(localStorage.getItem(STORAGE_KEYS.LEARNING_HOURS));
        hours += 1;
        localStorage.setItem(STORAGE_KEYS.LEARNING_HOURS, hours);
        
        showNotification('Topic completed! Great progress!', 'success');
        updateProgressDisplay();
    }
}

// Update course progress
function updateCourseProgress(courseId, moduleIndex) {
    let courseProgress = JSON.parse(localStorage.getItem(STORAGE_KEYS.COURSE_PROGRESS));
    
    if (!courseProgress[courseId]) {
        courseProgress[courseId] = [];
    }
    
    if (!courseProgress[courseId].includes(moduleIndex)) {
        courseProgress[courseId].push(moduleIndex);
        localStorage.setItem(STORAGE_KEYS.COURSE_PROGRESS, JSON.stringify(courseProgress));
        
        // Update learning hours
        let hours = parseInt(localStorage.getItem(STORAGE_KEYS.LEARNING_HOURS));
        hours += 0.5;
        localStorage.setItem(STORAGE_KEYS.LEARNING_HOURS, hours);
        
        updateProgressDisplay();
    }
}

// Get course completion percentage
function getCourseProgress(courseId, totalModules) {
    const courseProgress = JSON.parse(localStorage.getItem(STORAGE_KEYS.COURSE_PROGRESS));
    const completed = courseProgress[courseId]?.length || 0;
    return (completed / totalModules) * 100;
}

// Update all progress displays on page
function updateProgressDisplay() {
    // Update completed topics count
    const completedTopics = JSON.parse(localStorage.getItem(STORAGE_KEYS.COMPLETED_TOPICS));
    const completedCount = document.getElementById('completedTopics');
    if (completedCount) {
        completedCount.textContent = completedTopics.length;
    }
    
    // Update learning hours
    const hours = parseInt(localStorage.getItem(STORAGE_KEYS.LEARNING_HOURS));
    const hoursElement = document.getElementById('learningHours');
    if (hoursElement) {
        hoursElement.textContent = hours;
    }
    
    // Update certificates (simulate based on completed courses)
    const courseProgress = JSON.parse(localStorage.getItem(STORAGE_KEYS.COURSE_PROGRESS));
    const completedCourses = Object.values(courseProgress).filter(progress => progress.length >= 5).length;
    const certificatesElement = document.getElementById('certificates');
    if (certificatesElement) {
        certificatesElement.textContent = completedCourses;
    }
    
    // Update overall progress percentage
    const totalTopics = 12; // Total topics available
    const overallPercent = (completedTopics.length / totalTopics) * 100;
    const overallPercentage = document.getElementById('overallPercentage');
    if (overallPercentage) {
        overallPercentage.textContent = `${Math.round(overallPercent)}%`;
    }
    
    // Update circular progress chart if exists
    updateOverallProgressChart(overallPercent);
    
    // Update course progress bars
    updateCourseProgressBars();
    
    // Update achievements
    updateAchievements(completedTopics.length, completedCourses, hours);
}

// Update course progress bars on courses page
function updateCourseProgressBars() {
    const courseCards = document.querySelectorAll('.course-card');
    const courseProgress = JSON.parse(localStorage.getItem(STORAGE_KEYS.COURSE_PROGRESS));
    
    courseCards.forEach((card, index) => {
        const progressFill = card.querySelector('.progress-fill');
        if (progressFill) {
            const courseId = `course_${index}`;
            const completedModules = courseProgress[courseId]?.length || 0;
            const totalModules = 6; // Default modules per course
            const percentage = (completedModules / totalModules) * 100;
            progressFill.style.width = `${percentage}%`;
        }
    });
}

// Update achievements display
function updateAchievements(completedTopics, completedCourses, hours) {
    const achievementsList = document.getElementById('achievementsList');
    if (!achievementsList) return;
    
    const achievements = [];
    
    if (completedTopics >= 1) achievements.push({ name: 'First Steps', icon: '🌱', condition: true });
    if (completedTopics >= 5) achievements.push({ name: 'Knowledge Seeker', icon: '📚', condition: true });
    if (completedTopics >= 10) achievements.push({ name: 'Financial Guru', icon: '🏆', condition: true });
    if (completedCourses >= 1) achievements.push({ name: 'Course Graduate', icon: '🎓', condition: true });
    if (hours >= 10) achievements.push({ name: 'Dedicated Learner', icon: '⭐', condition: true });
    if (hours >= 50) achievements.push({ name: 'Master Student', icon: '👑', condition: true });
    
    achievementsList.innerHTML = achievements.map(achievement => `
        <div class="achievement-card">
            <div class="achievement-icon">${achievement.icon}</div>
            <div class="achievement-name">${achievement.name}</div>
        </div>
    `).join('');
}

// Initialize topic progress buttons
function initTopicProgressButtons() {
    const markCompleteBtn = document.getElementById('markCompleteBtn');
    if (markCompleteBtn) {
        const urlParams = new URLSearchParams(window.location.search);
        const topic = urlParams.get('topic') || urlParams.get('course');
        
        markCompleteBtn.addEventListener('click', () => {
            if (topic) {
                markTopicComplete(topic);
                updateTopicProgressDisplay(topic);
            }
        });
        
        // Update topic progress display
        updateTopicProgressDisplay(topic);
    }
}

// Update individual topic progress display
function updateTopicProgressDisplay(topicId) {
    if (!topicId) return;
    
    const completedTopics = JSON.parse(localStorage.getItem(STORAGE_KEYS.COMPLETED_TOPICS));
    const isComplete = completedTopics.includes(topicId);
    
    const progressFill = document.querySelector('.progress-fill');
    const progressPercent = document.getElementById('topicProgress');
    const markBtn = document.getElementById('markCompleteBtn');
    
    if (progressFill) {
        progressFill.style.width = isComplete ? '100%' : '0%';
    }
    
    if (progressPercent) {
        progressPercent.textContent = isComplete ? '100% Complete' : '0% Complete';
    }
    
    if (markBtn) {
        markBtn.disabled = isComplete;
        markBtn.textContent = isComplete ? 'Completed' : 'Mark as Complete';
    }
}

// Initialize course progress buttons
function initCourseProgressButtons() {
    const courseButtons = document.querySelectorAll('.course-card .btn-primary');
    courseButtons.forEach((btn, index) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const courseId = `course_${index}`;
            // Simulate marking first module complete
            updateCourseProgress(courseId, 0);
            updateCourseProgressBars();
            showNotification('Progress updated! Keep going!', 'success');
        });
    });
}

// Reset all progress
function resetAllProgress() {
    if (confirm('Are you sure you want to reset all your progress? This cannot be undone.')) {
        localStorage.removeItem(STORAGE_KEYS.COMPLETED_TOPICS);
        localStorage.removeItem(STORAGE_KEYS.COURSE_PROGRESS);
        localStorage.setItem(STORAGE_KEYS.LEARNING_HOURS, '0');
        
        // Reset but keep streak
        localStorage.setItem(STORAGE_KEYS.COMPLETED_TOPICS, JSON.stringify([]));
        localStorage.setItem(STORAGE_KEYS.COURSE_PROGRESS, JSON.stringify({}));
        
        updateProgressDisplay();
        showNotification('All progress has been reset.', 'info');
    }
}

// Reset button handler
const resetBtn = document.getElementById('resetProgress');
if (resetBtn) {
    resetBtn.addEventListener('click', resetAllProgress);
}

// Show notification helper
function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 1rem 1.5rem;
        background: ${type === 'success' ? '#1e7b4a' : type === 'error' ? '#dc3545' : '#17a2b8'};
        color: white;
        border-radius: 8px;
        z-index: 10000;
        animation: slideInRight 0.3s ease;
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}
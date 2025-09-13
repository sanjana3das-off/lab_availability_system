// Function to show a specific section and hide others
function showSection(sectionId) {
    // Hide all sections
    const sections = document.querySelectorAll('.details-section');
    sections.forEach(section => {
        section.style.display = 'none';
    });

    // Show the selected section
    const selectedSection = document.getElementById(sectionId);
    if (selectedSection) {
        selectedSection.style.display = 'block';
    }
}

// Event listeners for sidebar menu
function showDashboardDetails() {
    showSection('dashboardDetails'); 
}
function showPCDetails() {
    showSection('pcDetails');
}
function showEquipmentDetails() {
    showSection('equipmentDetails');
}
function showLabAvailabilityDetails() {
    showSection('labAvailabilityDetails');
}
function showLabInchargeDetails() {
    showSection('labInchargeDetails');
}


// Function to show a specific section and hide others
function showSection(sectionId) {
    const sections = document.querySelectorAll('.details-section');
    sections.forEach(section => {
        section.style.display = 'none'; // Hide all sections
    });

    const selectedSection = document.getElementById(sectionId);
    if (selectedSection) {
        selectedSection.style.display = 'block'; // Show the selected section
    }
}

// Detect URL parameters to show a specific section
function checkURLSection() {
    const params = new URLSearchParams(window.location.search);
    const sectionId = params.get('section'); // Get 'section' parameter
    if (sectionId) {
        showSection(sectionId); // Show the specific section
    }
}


// Call the function when the page loads
document.addEventListener('DOMContentLoaded', checkURLSection);

document.addEventListener('DOMContentLoaded', function () {
    const hash = window.location.hash;
    if (hash === '#equipmentDetails') {
        showSection('equipmentDetails');
    }
});

function showSendNotificationDetails() {
    document.getElementById('sendNotificationDetails').style.display = 'block';
    document.getElementById('pcDetails').style.display = 'none';
    document.getElementById('equipmentDetails').style.display = 'none';
    document.getElementById('labAvailabilityDetails').style.display = 'none';
}

function addExercise() {
    const exerciseSelect = document.getElementById('exerciseName');
    const exerciseId = exerciseSelect.value;
    const exerciseName = exerciseSelect.options[exerciseSelect.selectedIndex].text;
    const sets = document.getElementById('sets').value;
    const reps = document.getElementById('reps').value;
    const notes = document.getElementById('notes').value;

    if (!exerciseId || !sets || !reps) {
        alert('Please fill out all required fields');
    }

    const tableBody = document.querySelector('.dashboardTable tbody');
    const newRow = document.createElement('tr');
    newRow.innerHTML = `
        <td></td> <!-- Auto-incrementing # will be added by JS -->
        <td data-id="${exerciseId}">${exerciseName}</td>
        <td>${sets}</td>
        <td>${reps}</td>
        <td>${notes}</td>
        <td><button type="button" onclick="removeExercise(this)">Remove</button></td>
    `;
    tableBody.appendChild(newRow);

    // Reset form fields
    exerciseSelect.selectedIndex = 0;
    document.getElementById('sets').value = '';
    document.getElementById('reps').value = '';
    document.getElementById('notes').value = '';

    updateRowNumbers();
    updateWorkoutsInput();
}

function removeExercise(button) {
    const row = button.parentElement.parentElement;
    row.remove();
    updateRowNumbers();
    updateWorkoutsInput();
}

function updateRowNumbers() {
    const rows = document.querySelectorAll('.dashboardTable tbody tr');
    rows.forEach((row, index) => {
        row.children[0].textContent = index + 1;
    });
}

function updateWorkoutsInput() {
    const tableBody = document.querySelector('.dashboardTable tbody');
    const rows = tableBody.querySelectorAll('tr');
    const exercises = [];

    rows.forEach(row => {
        const exerciseId = row.children[1].getAttribute('data-id');
        const sets = row.children[2].textContent;
        const reps = row.children[3].textContent;
        const notes = row.children[4].textContent;
        exercises.push({ exerciseId, sets, reps, notes });
    });

    document.getElementById('workouts').value = JSON.stringify(exercises);
}
// -------------------------
// LOGIN REDIRECTION LOGIC
// -------------------------
document.getElementById('login-form').addEventListener('submit', function(e) {
    e.preventDefault();

    const role = document.querySelector('input[name="role"]:checked').value;
    const username = document.getElementById('username').value.trim().toLowerCase();
    const password = document.getElementById('password').value;

    if (!username || !password) {
        alert('Please fill in all fields');
        return;
    }

    // OWNER LOGIN
    if (role === 'owner') {
        window.location.href = 'owner-profile.html';
        return;
    }

    // EMPLOYEE LOGIN → REDIRECT TO EMPLOYEE PROFILE PAGE
    const employeePages = {
        "alok gaikwad": "employee-alok.html",
        "ramesh gaikwad": "employee-ramesh.html",
        "sayali sakpal": "employee-sayali.html",
        "ravin shinde": "employee-ravin.html",
        "ashok patil": "employee-ashok.html",
        "jyoti kadam": "employee-jyoti.html",
        "shantanu pandey": "employee-shantanu.html",
        "ramesh chaudhari": "employee-chaudhari.html"
    };

    if (employeePages[username]) {
        window.location.href = employeePages[username];
    } else {
        alert("Employee not found! Enter a valid employee username.");
    }
});


// -------------------------
// TASK MANAGEMENT LOGIC
// (for manage-task.html)
// -------------------------
if (document.getElementById('add-task-btn')) {
    const addTaskBtn = document.getElementById('add-task-btn');
    const newTaskInput = document.getElementById('new-task-input');
    const taskList = document.getElementById('task-list');

    addTaskBtn.addEventListener('click', () => {
        const taskText = newTaskInput.value.trim();
        if (taskText) {
            const li = document.createElement('li');
            li.textContent = taskText;

            const deleteBtn = document.createElement('button');
            deleteBtn.textContent = 'Delete';
            deleteBtn.classList.add('delete-btn');
            deleteBtn.addEventListener('click', () => {
                taskList.removeChild(li);
            });

            li.appendChild(deleteBtn);
            taskList.appendChild(li);
            newTaskInput.value = '';
        } else {
            alert('Please enter a task');
        }
    });
}
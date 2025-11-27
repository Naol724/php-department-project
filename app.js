const API = "http://localhost:8888/student-auth-app/api";

// REGISTER
function registerUser() {
    let username = document.getElementById("username").value;
    let email = document.getElementById("reg_email").value;
    let password = document.getElementById("reg_password").value;

    fetch(API + "/register.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ username, email, password })
    })
    .then(res => res.json())
    .then(data => {
        if(data.error) alert(data.error);
        else {
            alert(data.message);
            window.location = "index.html";
        }
    });
}

// LOGIN
function login() {
    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;

    fetch(API + "/login.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ email, password })
    })
    .then(res => res.json())
    .then(data => {
        if(data.status){
            localStorage.setItem("user", JSON.stringify(data.user));
            window.location = "dashboard.html";
        } else {
            alert(data.error);
        }
    });
}

// LOGOUT
function logout() {
    localStorage.removeItem("user");
    window.location = "index.html";
}

// LOAD students
if(window.location.pathname.includes("dashboard.html")) loadStudents();

function loadStudents() {
    fetch(API + "/get_students.php")
    .then(res => res.json())
    .then(data => {
        let rows = "";
        data.forEach(s => {
            rows += `
            <tr>
                <td>${s.full_name}</td>
                <td>${s.department}</td>
                <td>${s.year_level}</td>
                <td class="actions">
                  <button onclick="deleteStudent(${s.id})">Delete</button>
                  <button onclick="editStudent(${s.id}, '${s.full_name}', '${s.department}', ${s.year_level})">Edit</button>
                </td>
            </tr>`;
        });
        document.getElementById("studentsTable").innerHTML = rows;
    });
}

function addStudent() {
    let full_name = document.getElementById("full_name").value;
    let department = document.getElementById("department").value;
    let year = parseInt(document.getElementById("year").value);

    fetch(API + "/add_student.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ full_name, department, year })
    }).then(() => loadStudents());
}

function deleteStudent(id) {
    fetch(API + "/delete_student.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ id })
    }).then(() => loadStudents());
}

function editStudent(id, oldName, oldDep, oldYear) {
    const full_name = prompt("New Name:", oldName);
    const department = prompt("New Department:", oldDep);
    const year = parseInt(prompt("New Year Level:", oldYear));

    fetch(API + "/update_student.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ id, full_name, department, year })
    }).then(() => loadStudents());
}

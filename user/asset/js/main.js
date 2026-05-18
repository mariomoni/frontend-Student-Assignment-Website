const assignmentData = [
    { name: "Website Wireframe", subject: "UI/UX Design", deadline: "Oct 12", progress: 75, status: "primary" },
    { name: "Java API Integration", subject: "Backend Dev", deadline: "Oct 15", progress: 40, status: "warning" },
    { name: "Market Research Paper", subject: "Business", deadline: "Oct 20", progress: 10, status: "danger" },
    { name: "CSS Animation Task", subject: "Web Styling", deadline: "Completed", progress: 100, status: "success" }
];

const tableBody = document.getElementById('assignment-table-body');

const loadTable = () => {
    tableBody.innerHTML = assignmentData.map(task => `
        <tr class="animate__animated animate__fadeIn">
            <td><span class="fw-bold text-dark">${task.name}</span></td>
            <td><span class="badge bg-light text-secondary">${task.subject}</span></td>
            <td>${task.deadline}</td>
            <td>
                <div class="d-flex align-items-center">
                    <div class="progress w-75 me-2">
                        <div class="progress-bar bg-${task.status}" style="width: ${task.progress}%"></div>
                    </div>
                    <small>${task.progress}%</small>
                </div>
            </td>
            <td>
                <button class="btn btn-light btn-sm rounded-circle"><i class="fas fa-ellipsis-v"></i></button>
            </td>
        </tr>
    `).join('');
};

window.onload = loadTable;
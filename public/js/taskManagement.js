const normalizeDeadline = (deadline, minDeadline, maxDeadline) => {
    if (!deadline) return 1; // Null deadlines are treated as the latest possible deadline
    return (deadline.getTime() - minDeadline.getTime()) / (maxDeadline.getTime() - minDeadline.getTime());
}
document.addEventListener('DOMContentLoaded', () => {
    const slider = document.getElementById('priority-slider');
    const tableBody = document.querySelector('#tasks-prioritization-table tbody');
    let saveTimeout;
    slider.addEventListener('input', () => {
        clearTimeout(saveTimeout);
        const sliderValue = slider.value;

        // Fetch the task data from the table rows
        const tasks = Array.from(tableBody.querySelectorAll('tr'))
            .filter(row => !row.classList.contains('summary-row'))
            .map(row => {
            const deadlineText = row.children[4].textContent.trim();
            const priorityText = row.children[5].textContent.trim();
            const priorityMap = {
                'High': 3,
                'Medium': 2,
                'Low': 1
            };
            return {
                id: row.dataset.taskId,
                name: row.children[1].textContent.trim(),
                description: row.children[2].textContent.trim(),
                startDate: new Date(row.children[3].textContent.trim()),
                deadline: deadlineText && deadlineText !== 'N/A' ? new Date(deadlineText) : null,
                priority: priorityMap[priorityText] || 0 // Default to 0 if not found
            };
        });
        const deadlines = tasks.map(task => task.deadline).filter(Boolean); // Exclude nulls
        const minDeadline = deadlines.length ? new Date(Math.min(...deadlines.map(d => d.getTime()))) : new Date();
        const maxDeadline = deadlines.length ? new Date(Math.max(...deadlines.map(d => d.getTime()))) : new Date();

        // Sort tasks based on slider value
        tasks.sort((a, b) => {
            const weightPriority = sliderValue / 100; // Convert slider value to weight (0.0 - 1.0)
            const weightDeadline = 1 - weightPriority;

            // Normalize deadlines
            const normalizedDeadlineA = normalizeDeadline(a.deadline, minDeadline, maxDeadline);
            const normalizedDeadlineB = normalizeDeadline(b.deadline, minDeadline, maxDeadline);

            const scoreA = (weightDeadline * (1 - normalizedDeadlineA)) + (weightPriority * a.priority);
            const scoreB = (weightDeadline * (1 - normalizedDeadlineB)) + (weightPriority * b.priority);

            // Sort by combined score (higher score first)
            return scoreB - scoreA;
        });

        // Extract the summary row HTML
        const summaryRow = tableBody.querySelector('.summary-row');
        const summaryHTML = summaryRow ? summaryRow.outerHTML : '';
        const projectId = slider.dataset.projectId;

        // Rebuild the table rows based on the sorted order
        const taskRowsHTML = tasks.map((task, index) => `
              <tr class="task-prioritization-item" data-task-id="${task.id}">
                <td>${index + 1}</td>
                <td>
                            <a href="/project/${projectId}/task/${task.id}" class="task-link">
                ${task.name}
            </a>
                </td>
                <td>${task.description}</td>
                <td>${task.startDate.toISOString().split('T')[0]}</td>
                <td>${task.deadline ? task.deadline.toISOString().split('T')[0] : 'N/A'}</td>
                <td>
                    ${task.priority === 3 ? ' <i class="fa-solid fa-flag priority-high"></i>  High'
                    : task.priority === 2 ? ' <i class="fa-solid fa-flag priority-medium"></i> Medium'
                    : ' <i class="fa-solid fa-flag priority-low"></i> Low'}
                </td>
            </tr>
        `).join('');

        // Update the table body: add task rows and reappend the summary row
        tableBody.innerHTML = taskRowsHTML + summaryHTML;

        // Delay saving the value of the slider by 1 second after the last input
        saveTimeout = setTimeout(() => {
            const sliderValue = slider.value;

            fetch(`/project/${projectId}/update-slider-value`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    weight: sliderValue
                })
            })
                .then(response => {
                    if (!response.ok) {
                        console.error('Failed to save slider value');
                    }
                })
                .catch(err => console.error('Error saving slider value:', err));
        }, 1000);
    });
});

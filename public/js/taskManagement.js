const normalizeDeadline = (deadline, minDeadline, maxDeadline) => {
    if (!deadline){
        return -1;
    } // Null deadlines are treated as the latest possible deadline
    return 1 - ((deadline.getTime() - minDeadline.getTime()) / (maxDeadline.getTime() - minDeadline.getTime()));
}
const generateSuggestions = (tasks) => {
    // Generate suggestions based on the established order
    let suggestions = `<strong>Top Recommendations:</strong><ul>`;

    if (tasks.length > 0) {
        const topTask = tasks[0]; // The highest-priority task based on the current order
        suggestions += `<li><strong>Start with:</strong> ${topTask.name}. ${
            topTask.priority === 3
                ? 'This is a high-priority task.'
                : topTask.deadline
                    ? `It has a deadline of  ${formatDate(topTask.deadline)}.`
                    : 'It is an important task based on your preferences.'
        }</li>`;
    }

    if (tasks.length > 1) {
        const nextTasks = tasks.slice(1, 4); // Next 3 tasks to follow
        if (nextTasks.length) {
            suggestions += `<li><strong>Next tasks to focus on:</strong> ${nextTasks.map(task => task.name).join(', ')}.</li>`;
        }
    }

    // Check for overdue tasks
    const overdueTasks = tasks.filter(task => task.deadline && new Date(task.deadline) < new Date());
    if (overdueTasks.length > 0) {
        suggestions += `<li><strong>Attention:</strong> ${overdueTasks.map(task => task.name).join(', ')} are overdue. Address them immediately!</li>`;
    }

    // Check for tasks with high priority further down the list
    const highPriorityLater = tasks.slice(3).filter(task => task.priority === 3);
    if (highPriorityLater.length > 0) {
        suggestions += `<li><strong>Plan ahead:</strong> These high-priority tasks are coming up: ${highPriorityLater.map(task => task.name).join(', ')}. Prepare to handle them soon.</li>`;
    }

    if (tasks.length === 0) {
        suggestions += `<li>No specific recommendations. There are no tasks available.</li>`;
    }

    suggestions += `</ul>`;
    return suggestions;
};

function orderTasks(slider, tasks){
    const tableBody = document.querySelector('#tasks-prioritization-table tbody');
    const sliderValue = slider.value;

    const deadlines = tasks.map(task => task.deadline).filter(Boolean); // Exclude nulls
    const minDeadline = deadlines.length ? new Date(Math.min(...deadlines.map(d => d.getTime()))) : new Date();
    const maxDeadline = deadlines.length ? new Date(Math.max(...deadlines.map(d => d.getTime()))) : new Date();

    // Sort tasks based on slider value
    const sortedTasks = [...tasks].sort((a, b) => {
        let weightPriority = sliderValue / 100; // Convert slider value to weight (0.0 - 1.0)
        let weightDeadline = 1.0 - weightPriority;
        if(weightPriority === 0)weightPriority = 0.01; //Priority is tiebreaker
        if(weightDeadline === 0)weightDeadline = 0.01; //Deadline is tiebreaker
        // Normalize deadlines
        const normalizedDeadlineA = normalizeDeadline(a.deadline, minDeadline, maxDeadline);
        const normalizedDeadlineB = normalizeDeadline(b.deadline, minDeadline, maxDeadline);

        const scoreA = (weightDeadline * normalizedDeadlineA) + (weightPriority * a.priority);
        const scoreB = (weightDeadline * normalizedDeadlineB) + (weightPriority * b.priority);

        // Sort by combined score (higher score first)
        return scoreB - scoreA;
    });

    // Extract the summary row HTML
    const summaryRow = tableBody.querySelector('.summary-row');
    const summaryHTML = summaryRow ? summaryRow.outerHTML : '';
    const projectId = slider.dataset.projectId;

    // Rebuild the table rows based on the sorted order
    const taskRowsHTML = sortedTasks.map((task, index) => `
              <tr class="task-prioritization-item" data-task-id="${task.id}">
                <td>${index + 1}</td>
                <td>
                            <a href="/project/${projectId}/task/${task.id}" class="task-link">
                ${task.name}
            </a>
                </td>
                <td>${task.description}</td>
                <td>${formatDate(task.startDate)}</td>
                <td>${task.deadline ? formatDate(task.deadline) : 'N/A'}</td>
                <td>
                    ${task.priority === 3 ? ' <i class="fa-solid fa-flag priority-high"></i>  High'
        : task.priority === 2 ? ' <i class="fa-solid fa-flag priority-medium"></i> Medium'
            : ' <i class="fa-solid fa-flag priority-low"></i> Low'}
                </td>
            </tr>
        `).join('');
    // Update the table body: add task rows and reappend the summary row
    tableBody.innerHTML = taskRowsHTML + summaryHTML;

    const suggestionsContent = document.getElementById('suggestions-content');
    // Generate and update suggestions
    suggestionsContent.innerHTML = generateSuggestions(sortedTasks);
}
document.addEventListener('DOMContentLoaded', () => {
    const slider = document.getElementById('priority-slider');
    const tableBody = document.querySelector('#tasks-prioritization-table tbody');
    let saveTimeout;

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
    orderTasks(slider, tasks);

    slider.addEventListener('input', () => {
        clearTimeout(saveTimeout);
        orderTasks(slider, tasks);
        const projectId = slider.dataset.projectId;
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

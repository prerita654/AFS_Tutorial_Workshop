
// PART 1: FETCH API PRACTICE


const API = "https://jsonplaceholder.typicode.com";

const getButton = document.getElementById("fetch-get");
const postButton = document.getElementById("fetch-post");
const fetchOutput = document.getElementById("fetch-output");

if (getButton && fetchOutput) {
    getButton.addEventListener("click", async function () {
        try {
            const response = await fetch(`${API}/posts/1`);

            if (!response.ok) {
                throw new Error("Server returned " + response.status);
            }

            const post = await response.json();

            fetchOutput.textContent = JSON.stringify(post, null, 2);

        } catch (error) {
            console.error(error);
            fetchOutput.textContent = "Something went wrong.";
        }
    });
}

if (postButton && fetchOutput) {
    postButton.addEventListener("click", async function () {
        try {
            const response = await fetch(`${API}/posts`, {
                method: "POST",

                headers: {
                    "Content-Type": "application/json"
                },

                body: JSON.stringify({
                    title: "Hello",
                    body: "My first post",
                    userId: 1
                })
            });

            if (!response.ok) {
                throw new Error("Server returned " + response.status);
            }

            const post = await response.json();

            fetchOutput.textContent =
                "Status: " + response.status + "\n" +
                JSON.stringify(post, null, 2);

        } catch (error) {
            console.error(error);
            fetchOutput.textContent = "Something went wrong.";
        }
    });
}


// PART 2: COURSE DELETE MODAL

const courseTable = document.getElementById("courses-table");
const modal = document.getElementById("course-modal");
const modalBody = document.getElementById("modal-body");

if (courseTable && modal && modalBody) {

    const modalTitle = modal.querySelector(".modal-header h2");

    const coursesUrl = courseTable.dataset.coursesUrl;
    const indexUrl = courseTable.dataset.indexUrl;
    const searchUrl = courseTable.dataset.searchUrl;
    const isAdmin = courseTable.dataset.admin === "1";

    // Open delete confirmation modal
    async function openDeleteModal(button) {

        const id = button.dataset.id;

        modalTitle.textContent = "Confirm Deletion?";
        modalBody.textContent = "Loading...";

        modal.classList.add("open");

        try {
            const response = await fetch(
                `${coursesUrl}/${id}/delete`,
                {
                    headers: {
                        Accept: "text/html",
                        "X-Requested-With": "XMLHttpRequest"
                    }
                }
            );

            if (!response.ok) {
                throw new Error("Could not load confirmation.");
            }

            const html = await response.text();

            modalBody.innerHTML = html;

        } catch (error) {
            console.error(error);
            modalBody.textContent =
                "Failed to load confirmation. Please try again.";
        }
    }


    // Confirm and delete course
    async function confirmDelete(button) {

        const id = button.dataset.id;

        const form = document.getElementById(
            "delete-confirmation"
        );

        const token = form.querySelector(
            'input[name="_token"]'
        ).value;

        button.disabled = true;
        button.textContent = "Deleting...";

        try {
            const response = await fetch(`${coursesUrl}/${id}`, {
                method: "DELETE",

                headers: {
                    "X-CSRF-TOKEN": token,
                    "X-Requested-With": "XMLHttpRequest",
                    Accept: "application/json"
                }
            });

            if (!response.ok) {
                throw new Error("Request failed: " + response.status);
            }

            const row = courseTable.querySelector(
                `tr[data-course-id="${id}"]`
            );

            if (row) {
                row.remove();
            }

            modal.classList.remove("open");

            // Show empty message if no course remains
            if (courseTable.querySelectorAll("tbody tr[data-course-id]").length === 0) {
                renderCourses([]);
            }

        } catch (error) {
            console.error(error);

            alert("Could not delete the course. Please try again.");

            button.disabled = false;
            button.textContent = "Yes, Delete";
        }
    }


    // Handle delete and confirm button clicks
    document.addEventListener("click", function (event) {

        const deleteButton = event.target.closest("[data-open-delete]");

        if (deleteButton && courseTable.contains(deleteButton)) {
            openDeleteModal(deleteButton);
        }

        const confirmButton = event.target.closest("[data-confirm-delete]");

        if (confirmButton && modal.contains(confirmButton)) {
            confirmDelete(confirmButton);
        }

        // Close modal
        if (
            event.target.closest("[data-modal-close]") ||
            event.target === modal
        ) {
            modal.classList.remove("open");
        }
    });


    // ========================================
    // PART 3: SEARCH COURSES
    // ========================================

    const searchInput = document.getElementById("search");

    let controller = null;
    let timeoutId = null;


    // Render courses in the table
    function renderCourses(courses) {

        const tbody = courseTable.querySelector("tbody");

        tbody.innerHTML = "";

        const status = document.getElementById("course-search-status");

if (status) {
    status.textContent = courses.length + " course(s) found.";
}

        if (courses.length === 0) {

            const row = document.createElement("tr");
            const cell = document.createElement("td");

            cell.colSpan = 7;
            cell.textContent = "No courses found.";

            row.appendChild(cell);
            tbody.appendChild(row);

            return;
        }

        courses.forEach(function (course) {

            const row = document.createElement("tr");

            row.dataset.courseId = course.id;

            function addCell(value) {
                const cell = document.createElement("td");

                cell.textContent = value ?? "";

                row.appendChild(cell);
            }

            addCell(course.id);
            addCell(course.name);
            addCell(course.code);
            addCell(course.duration);
            addCell(course.fee);
            addCell(course.difficulty);

            const actionCell = document.createElement("td");

            const viewLink = document.createElement("a");

            viewLink.href = `${coursesUrl}/${course.id}`;
            viewLink.textContent = "View";

            actionCell.appendChild(viewLink);

            if (isAdmin) {

                const editLink = document.createElement("a");

                editLink.href = `${coursesUrl}/${course.id}/edit`;
                editLink.textContent = " | Edit";

                actionCell.appendChild(editLink);

                const deleteButton = document.createElement("button");

                deleteButton.type = "button";
                deleteButton.textContent = "Delete";
                deleteButton.dataset.openDelete = "";
                deleteButton.dataset.id = course.id;

                actionCell.appendChild(deleteButton);
            }

            row.appendChild(actionCell);

            tbody.appendChild(row);
        });
    }


    // Send search request
    async function searchCourses() {

        if (controller) {
            controller.abort();
        }

        controller = new AbortController();

        const searchTerm = searchInput.value;

        const params = new URLSearchParams({
            search: searchTerm
        });

        try {

            const response = await fetch(
                `${searchUrl}?${params}`,
                {
                    headers: {
                        Accept: "application/json",
                        "X-Requested-With": "XMLHttpRequest"
                    },

                    signal: controller.signal
                }
            );

            if (!response.ok) {
                throw new Error("Server returned " + response.status);
            }

            const courses = await response.json();

            renderCourses(courses);

        } catch (error) {

    if (error.name === "AbortError") {
        return;
    }

    console.error("Search error:", error);

    const status = document.getElementById("course-search-status");

    if (status) {
        status.textContent = "Unable to search courses. Please try again.";
    }
}
    }


    // Debounce search
    if (searchInput) {

        searchInput.addEventListener("input", function () {

            clearTimeout(timeoutId);

            if (controller) {
                controller.abort();
            }

            timeoutId = setTimeout(searchCourses, 300);
        });
    }

}

// PART 4: STUDENT SEARCH AND PAGINATION

const studentTable = document.getElementById("students-table");

if (studentTable) {

    const studentSearch = document.getElementById("student-search");
    const studentStatus = document.getElementById("student-status");
    const studentPage = document.getElementById("student-page");
    const prevButton = document.getElementById("student-prev");
    const nextButton = document.getElementById("student-next");

    const studentUrl = studentTable.dataset.url;

    let currentPage = 1;
    let lastPage = 1;
    let searchTimeout = null;
    let studentController = null;

    async function loadStudents(page = 1) {

        if (studentController) {
            studentController.abort();
        }

        studentController = new AbortController();

        const params = new URLSearchParams({
            search: studentSearch.value,
            page: page
        });

        studentStatus.textContent = "Loading students...";

        try {

            const response = await fetch(
                `${studentUrl}?${params}`,
                {
                    headers: {
                        Accept: "application/json",
                        "X-Requested-With": "XMLHttpRequest"
                    },
                    signal: studentController.signal
                }
            );

            if (!response.ok) {
                throw new Error("Server error: " + response.status);
            }

            const result = await response.json();

            const tbody = studentTable.querySelector("tbody");

            tbody.innerHTML = "";

            currentPage = result.current_page;
            lastPage = result.last_page;

            if (result.data.length === 0) {

                tbody.innerHTML =
                    '<tr><td colspan="6">No students found.</td></tr>';

            } else {

                result.data.forEach(student => {

                    const row = document.createElement("tr");

                    [
                        student.id,
                        student.name,
                        student.email,
                        student.phone,
                        student.address,
                        student.date_of_birth
                    ].forEach(value => {

                        const cell = document.createElement("td");

                        cell.textContent = value ?? "";

                        row.appendChild(cell);
                    });

                    tbody.appendChild(row);
                });
            }

            studentStatus.textContent =
                result.total + " student(s) found.";

            studentPage.textContent =
                `Page ${currentPage} of ${lastPage}`;

            prevButton.disabled = currentPage <= 1;
            nextButton.disabled = currentPage >= lastPage;

        } catch (error) {

            if (error.name === "AbortError") {
                return;
            }

            console.error("Student search error:", error);

            studentStatus.textContent =
                "Unable to load students. Please try again.";
        }
    }

    studentSearch.addEventListener("input", function () {

        clearTimeout(searchTimeout);

        if (studentController) {
            studentController.abort();
        }

        searchTimeout = setTimeout(function () {
            loadStudents(1);
        }, 300);
    });

    prevButton.addEventListener("click", function () {
        if (currentPage > 1) {
            loadStudents(currentPage - 1);
        }
    });

    nextButton.addEventListener("click", function () {
        if (currentPage < lastPage) {
            loadStudents(currentPage + 1);
        }
    });

    loadStudents();

}
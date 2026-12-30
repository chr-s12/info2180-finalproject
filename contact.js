const assignBtn = document.querySelector('.assign-btn');
const switchBtn = document.querySelector('.switch-btn');
const noteForm = document.querySelector('.note-form');

const contactType = document.getElementById('contact-type');
const assignedTo = document.getElementById('assigned-to');
const updatedAt = document.getElementById('updated-at');

//Event Listeners
assignBtn.addEventListener('click', assignContact);
switchBtn.addEventListener('click', switchType);
noteForm.addEventListener('submit', addNote);


async function assignContact() {

    const formData = new FormData();
    formData.append('action', 'assign');

    try {
        const response = await fetch(window.location.href, {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            assignedTo.textContent = data.assigned_to;
            updatedAt.textContent = data.updated_at;
        }

    } catch (error) {
        console.error('Error assigning contact:', error);
    }
}

async function switchType() {

    const formData = new FormData();
    formData.append('action', 'switch');

    try {
        const response = await fetch(window.location.href, {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (data.success) {

            contactType.textContent = data.type;
            updatedAt.textContent = data.updated_at;

            switchBtn.innerHTML = `
                <i class="fa-solid fa-right-left"></i>
                Switch to ${data.type === 'Sales Lead'
                    ? 'Support' : 'Sales Lead'}
            `;
        }

    } catch (error) {
        console.error('Error switching contact type:', error);
    }
}

async function addNote(event) {

    event.preventDefault();

    const formData = new FormData(noteForm);
    formData.append('action', 'add_note');

    try {
        const response = await fetch(window.location.href, {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (data.success) {

            const note = document.createElement('div');
            note.className = 'note';

            const author = document.createElement('strong');
            author.textContent = data.author;

            const comment = document.createElement('p');
            comment.textContent = data.comment;

            const date = document.createElement('small');
            date.textContent = data.created_at;

            note.append(author, comment, date);

            document.querySelector('.notes-section > p')?.remove();

            document.querySelector('.notes-section h2').after(note);

            updatedAt.textContent = data.updated_at;

            noteForm.reset();

        } else {
            alert(data.message);
        }

    } catch (error) {
        console.error('Error adding note:', error);
    }
}

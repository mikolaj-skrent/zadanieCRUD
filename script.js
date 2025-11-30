const tableCRUD = document.querySelector('table');
const modal = document.getElementById('modal');
const userForm = document.getElementById('userForm');
const modalTitle = document.getElementById('modalTitle');
const closeModalBtn = document.getElementById('closeModal');
const addUserBtn = document.querySelector('.addUserBtn');

let currentUserId = null;

// Obsługa przycisków Delete
tableCRUD.querySelectorAll('.delete-btn').forEach(button => {
    button.addEventListener('click', () => {
        let userID = button.dataset.id;
        const data = {
            action: 'delete',
            id: userID
        }
        apiBackend(data);
    });
});

// Obsługa przycisków Edit
tableCRUD.querySelectorAll('.edit-btn').forEach(button => {
    button.addEventListener('click', () => {
        currentUserId = button.dataset.id;
        modalTitle.textContent = 'Edytuj użytkownika';
        
        document.getElementById('name').value = button.dataset.name;
        document.getElementById('lastname').value = button.dataset.lastname;
        document.getElementById('avatar').value = button.dataset.avatar;
        
        openModal();
    });
});

// Obsługa przycisku Add
addUserBtn.addEventListener('click', () => {
    currentUserId = null;
    modalTitle.textContent = 'Dodaj użytkownika';
    userForm.reset();
    openModal();
});

// Zamykanie modala
closeModalBtn.addEventListener('click', closeModal);
modal.addEventListener('click', (e) => {
    if(e.target === modal) {
        closeModal();
    }
});

// Obsługa formularza
userForm.addEventListener('submit', (e) => {
    e.preventDefault();
    
    const formData = new FormData(userForm);
    const data = {
        action: currentUserId ? 'update' : 'insert',
        name: formData.get('name'),
        lastname: formData.get('lastname'),
        avatar: formData.get('avatar')
    };
    
    if(currentUserId) {
        data.id = currentUserId;
    }
    
    apiBackend(data);
    closeModal();
});

function openModal() {
    modal.style.display = 'flex';
}

function closeModal() {
    modal.style.display = 'none';
    userForm.reset();
    currentUserId = null;
}

function apiBackend(data){
    fetch('api.php', { 
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    }).then(response => response.json())
      .then(data => {
        notifyMsg(data.status, data.message)
      });
}

function notifyMsg(status, message){
    const notifyDiv = document.createElement('div');
    notifyDiv.classList.add('notify');

    const statusSpan = document.createElement('span');
    statusSpan.textContent = status;
    notifyDiv.appendChild(statusSpan);
    
    const messageSpan = document.createElement('span');
    messageSpan.textContent = message;
    notifyDiv.appendChild(messageSpan);

    switch(status){
        case 'success':
            notifyDiv.style.backgroundColor = '#028502ff';
            break;
        case 'error':
            notifyDiv.style.backgroundColor = '#ff0000ff';
            break;
        default:
            notifyDiv.style.backgroundColor = '#000000ff';
    }
    
    document.body.appendChild(notifyDiv);

    setTimeout(() => {
        document.body.removeChild(notifyDiv);
        if(status === 'success'){
            location.reload();
        }
    }, 2000);
}

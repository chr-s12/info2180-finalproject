// The form is loaded later by fetch, so listen on the document
document.addEventListener('submit', function (event) {
    if (event.target.id !== 'contact-form') {
        return;
    }
    event.preventDefault();               // stop the page refreshing

    var form = event.target;
    var message = document.querySelector('#message');

    fetch('add_contact.php', { method: 'POST', body: new FormData(form) })
        .then(function (response) {
            if (response.redirected) {
                window.location = response.url;
                return;
            }
            return response.json().then(function (result) {
                message.textContent = result.message;
                message.className = result.success ? 'success' : 'error';
                if (result.success) {
                    form.reset();
                }
            });
        })
        .catch(function () {
            message.textContent = 'Could not save the contact. Try again.';
            message.className = 'error';
        });
});

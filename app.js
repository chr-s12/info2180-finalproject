// Fetch a PHP page and place it inside <main>, with no browser refresh
function loadPage(url) {
    fetch(url)
        .then(function (response) {
            if (response.redirected) {          // session ended
                window.location = response.url;
                return;
            }
            if (!response.ok) {
                throw new Error('Request failed');
            }
            return response.text().then(function (html) {
                document.querySelector('#content').innerHTML = html;
            });
        })
        .catch(function () {
            document.querySelector('#content').textContent = 'Could not load the page. Try again.';
        });
}

// One listener handles every element with data-page, even ones added later
document.addEventListener('click', function (event) {
    var target = event.target.closest('[data-page]');
    if (target) {
        event.preventDefault();
        loadPage(target.getAttribute('data-page'));
    }
});

loadPage('contacts.php');

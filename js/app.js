function loadPage(url) {
    fetch(url)
        .then(function (response) {
            if (response.redirected) {          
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


document.addEventListener('click', function (event) {
    var target = event.target.closest('[data-page]');
    if (target) {
        event.preventDefault();
        loadPage(target.getAttribute('data-page'));
    }
});

loadPage('contacts.php');

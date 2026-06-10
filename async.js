let currentPage = 'main';

function openPage(page) {
    currentPage = page;
    fetch(`async/${page}.html`)
        .then(response => response.text())
        .then(data => {
            document.getElementById('content').innerHTML = data;
            if (page === 'main') {
                document.getElementById('content').scrollIntoView({ behavior: 'smooth' });
            }
            
        })
        .catch(error => console.error('Ошибка загрузки:', error));
}

function toFeedback() {
    setTimeout(() => {
        const feedback = document.getElementById('feedback');
        if (feedback) {
            feedback.scrollIntoView({ behavior: 'smooth' });
        }
    }, 100);
}

openPage('main');   
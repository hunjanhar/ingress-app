let api = "https://ok.surf/api/v1/cors/news-feed";
let news = document.getElementById('news');
const newsContainer = document.getElementById('news');
const loader = document.getElementById('loader');

/*
fetch(api).then(responce => {
    return responce.json();
}).then(
    data => {
        console.log(data);
    }
)
*/
/*
async function fetchdata(){
    try{
        const responce = await fetch(api);
        if(!responce.ok){
            console.log(responce.statusText);
        }
        const data = await responce.json();
        console.log(data);
    }
    catch(e){
        console.log(e);
    }
}

fetchdata();
*/

function showLoader() {
  loader.classList.remove('d-none');
}

function hideLoader() {
  loader.classList.add('d-none');
}

function fetchNews(category = 'World') {
  newsContainer.innerHTML = '';
  showLoader();

  fetch(api)
    .then(res => {
      if (!res.ok) {
        throw new Error(`HTTP error! Status: ${res.status}`);
      }
      return res.json();
    })
    .then(data => {
      let arr = data[category] || [];

      arr.forEach(element => {
        const newdiv = document.createElement('div');
        newdiv.className = "col-md-6 col-lg-4 mb-4";

        newdiv.innerHTML = `
          <div class="card h-100">
            <img src="${element.og}" class="card-img-top" alt="News Image">
            <div class="card-body">
              <div class="d-flex align-items-center mb-2">
                <img src="${element.source_icon}" height="30" width="30" class="mr-2" alt="Source Icon">
                <b>${element.source}</b>
              </div>
              <h5 class="card-title">${element.title}</h5>
              <a href="${element.link}" target="_blank" class="btn btn-primary">More Details</a>
            </div>
          </div>
        `;
        newsContainer.appendChild(newdiv);
      });
    })
    .catch(err => {
      console.error('Fetch Error:', err);
      newsContainer.innerHTML = `<div class="col-12 alert alert-danger">Failed to load news. Please try again.</div>`;
    })
    .finally(() => {
      hideLoader();
    });
}

fetchNews('World');
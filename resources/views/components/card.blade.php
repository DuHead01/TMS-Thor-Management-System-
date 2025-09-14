


<div class="container">

<div class="card" id="card1">
    <h1>Vendas</h1>
    <p>R$00,00</p>
    <button class="filtro-btn" onclick="toggleFiltro('filtro1')">Filtrar</button>
    <div class="filtro-card" id="filtro1" style="display: none;">
        <div class="filtro-container">
            <input type="text" id="dataRange1" placeholder="dd/mm/aaaa – dd/mm/aaaa" oninput="formatarDataRange(this)">
            <button onclick="aplicarFiltro('vendas')">FILTRAR</button>
        </div>
    </div>
</div>
<div class="card" id="card2">
    <h1>Compras</h1>
    <p>R$00,00</p>
    <button class="filtro-btn" onclick="toggleFiltro('filtro2')">Filtrar</button>
    <div class="filtro-card" id="filtro2" style="display: none;">
        <div class="filtro-container">
            <input type="text" id="dataRange2" placeholder="dd/mm/aaaa – dd/mm/aaaa" oninput="formatarDataRange(this)">
            <button onclick="aplicarFiltro('compras')">FILTRAR</button>
        </div>
    </div>
</div>
<div class="card" id="card3">
    <h1>À receber</h1>
    <p>R$00,00</p>
    <button class="filtro-btn" onclick="toggleFiltro('filtro3')">Filtrar</button>
    <div class="filtro-card" id="filtro3" style="display: none;">
        <div class="filtro-container">
            <input type="text" id="dataRange3" placeholder="dd/mm/aaaa – dd/mm/aaaa" oninput="formatarDataRange(this)">
            <button onclick="aplicarFiltro('receber')">FILTRAR</button>
        </div>
    </div>
</div>

</div>

<style>


@import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');


.container{
    display: grid;
    grid-template-areas: 
    "card1 card2 card3";
    justify-content: center;
    gap: 20px;
    margin-left: 1vw;
    font-family: 'Poppins', sans-serif;
}

.container1{
    display: grid;
    grid-template-areas: 
    "filtro";
    justify-content: center;
    gap: 20px;
    margin:10px 0 2vh 0;
    font-family: 'Poppins', sans-serif;
}


.card {
    background-color: #1e1e1e;
    color: white;
    padding: 20px 20px;
    border-radius: 5px;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
    width: 20vw;
}

.card h2 {
    margin: 0;
    font-size: 1.2em;
    text-decoration: underline;
    color: #d3e3ff; 
}
.card p {
    margin-top: 20px;
    font-size: 2em;
    font-weight: lighter;
}

.filtro-btn {
    background-color: #007bff;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 12px;
    margin-top: 15px;
    transition: background-color 0.3s;
}

.filtro-btn:hover {
    background-color: #0056b3;
}

.filtro-card {
    margin-top: 15px;
    padding-top: 15px;
    border-top: 1px solid #333;
}

.filtro-card .filtro-container {
    background: #2a2a2a;
    border: 1px solid #555;
}

.filtro-card .filtro-container input {
    background: #2a2a2a;
    color: white;
    min-width: 180px;
    font-size: 11px;
}

.filtro-card .filtro-container input::placeholder {
    color: #999;
}


@media all and (max-width: 600px) {
    .container {
        grid-template-areas: 
        "card1"
        "card2"
        "card3";
    }

    .card {
        width: 200px;
        margin: 10px 0; 
    }

    .filtro-card .filtro-container {
        flex-direction: column;
    }

    .filtro-card .filtro-container input {
        min-width: auto;
        width: 100%;
        border-bottom: 1px solid #555;
    }

    .filtro-card .filtro-container input:last-of-type {
        border-bottom: none;
    }
}


.filtro-container {
      display: flex;
      border: 1px solid #aaa;
      border-radius: 8px;
      overflow: hidden;
      background: #e6e6e6;
    }

    .filtro-container input {
      border: none;
      padding: 10px 14px;
      font-size: 12px;
      background: transparent;
      outline: none;
      min-width: 220px;
    }

    .filtro-container button {
      border: none;
      background: #000;
      color: #fff;
      padding: 10px 20px;
      cursor: pointer;
      font-weight: bold;
      transition: background 0.3s;
    }

    .filtro-container button:hover {
      background: #333;
    }

</style>

<script>
function toggleFiltro(filtroId) {
    const filtro = document.getElementById(filtroId);
    const isVisible = filtro.style.display !== 'none';
    
    // Esconde todos os outros filtros primeiro
    const todosFiltros = document.querySelectorAll('.filtro-card');
    todosFiltros.forEach(f => f.style.display = 'none');
    
    // Se o filtro clicado estava escondido, mostra ele
    if (isVisible) {
        filtro.style.display = 'none';
    } else {
        filtro.style.display = 'block';
    }
}

function aplicarFiltro(tipo) {
    let dataRangeId;
    
    // Determina qual input usar baseado no tipo
    switch(tipo) {
        case 'vendas':
            dataRangeId = 'dataRange1';
            break;
        case 'compras':
            dataRangeId = 'dataRange2';
            break;
        case 'receber':
            dataRangeId = 'dataRange3';
            break;
    }
    
    const dataRange = document.getElementById(dataRangeId);
    const valor = dataRange.value;
    
    if (!valor || !valor.includes('–')) {
        alert('Por favor, insira um intervalo de datas válido (DD/MM/AAAA – DD/MM/AAAA)');
        return;
    }
    
    // Aqui você pode implementar a lógica de filtro
    console.log(`Filtrando ${tipo} com datas: ${valor}`);
    
    // Exemplo de como você poderia processar as datas
    const [dataInicio, dataFim] = valor.split(' – ');
    console.log(`Data início: ${dataInicio}, Data fim: ${dataFim}`);
    
    // Aqui você faria a requisição para o backend ou atualizaria os dados
    // Por exemplo: fetch(`/api/filtrar-${tipo}?inicio=${dataInicio}&fim=${dataFim}`)
    
    alert(`Filtro aplicado para ${tipo}: ${valor}`);
}
</script>

<script src="{{ asset('js/format.js') }}"></script>




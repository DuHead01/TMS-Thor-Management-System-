function formatarCNPJ(input) {
    let valor = input.value.replace(/\D/g, '');
    
    if (valor.length <= 2) {
      input.value = valor;
    } else if (valor.length <= 5) {
      input.value = valor.replace(/^(\d{2})(\d)/, '$1.$2');
    } else if (valor.length <= 8) {
      input.value = valor.replace(/^(\d{2})(\d{3})(\d)/, '$1.$2.$3');
    } else if (valor.length <= 12) {
      input.value = valor.replace(/^(\d{2})(\d{3})(\d{3})(\d)/, '$1.$2.$3/$4');
    } else {
      input.value = valor.replace(/^(\d{2})(\d{3})(\d{3})(\d{4})(\d)/, '$1.$2.$3/$4-$5');
    }
  }

  function formatarIE(input) {
    let valor = input.value.replace(/\D/g, '');
    
    if (valor.length <= 3) {
      input.value = valor;
    } else if (valor.length <= 6) {
      input.value = valor.replace(/^(\d{3})(\d)/, '$1.$2');
    } else {
      input.value = valor.replace(/^(\d{3})(\d{3})(\d)/, '$1.$2.$3');
    }
  }

  function formatarCEP(input) {
    let valor = input.value.replace(/\D/g, '');
    
    if (valor.length <= 5) {
      input.value = valor;
    } else {
      input.value = valor.replace(/^(\d{5})(\d)/, '$1-$2');
    }
  }

  function formatarData(input) {
    let valor = input.value.replace(/\D/g, '');
    
    // Se não há valor, não faz nada
    if (!valor) return;
    
    // Formata a data individual
    if (valor.length <= 2) {
      input.value = valor;
    } else if (valor.length <= 4) {
      input.value = valor.replace(/^(\d{2})(\d)/, '$1/$2');
    } else if (valor.length <= 8) {
      input.value = valor.replace(/^(\d{2})(\d{2})(\d{4})/, '$1/$2/$3');
    } else {
      // Limita a 8 dígitos (DD/MM/AAAA)
      input.value = valor.substring(0, 8).replace(/^(\d{2})(\d{2})(\d{4})/, '$1/$2/$3');
    }
  }

  function formatarDataRange(input) {
    // Remove todos os caracteres que não são números
    let valor = input.value.replace(/\D/g, '');
    
    // Se não há valor, limpa o campo
    if (!valor) {
      input.value = '';
      return;
    }
    
    // Se tem menos de 8 dígitos, formata apenas a primeira data
    if (valor.length <= 8) {
      if (valor.length <= 2) {
        input.value = valor;
      } else if (valor.length <= 4) {
        input.value = valor.replace(/^(\d{2})(\d)/, '$1/$2');
      } else if (valor.length <= 8) {
        input.value = valor.replace(/^(\d{2})(\d{2})(\d{4})/, '$1/$2/$3');
      }
    } else {
      // Se tem mais de 8 dígitos, formata as duas datas
      let primeiraData = valor.substring(0, 8);
      let segundaData = valor.substring(8, 16);
      
      // Formata a primeira data
      let primeiraFormatada = primeiraData.replace(/^(\d{2})(\d{2})(\d{4})/, '$1/$2/$3');
      
      // Formata a segunda data
      let segundaFormatada = '';
      if (segundaData.length > 0) {
        if (segundaData.length <= 2) {
          segundaFormatada = segundaData;
        } else if (segundaData.length <= 4) {
          segundaFormatada = segundaData.replace(/^(\d{2})(\d)/, '$1/$2');
        } else if (segundaData.length <= 8) {
          segundaFormatada = segundaData.replace(/^(\d{2})(\d{2})(\d{4})/, '$1/$2/$3');
        }
      }
      
      // Monta o resultado final
      if (segundaFormatada) {
        input.value = primeiraFormatada + ' – ' + segundaFormatada;
      } else {
        input.value = primeiraFormatada;
      }
    }
  }


  


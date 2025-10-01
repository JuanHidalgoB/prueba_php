document.addEventListener('DOMContentLoaded', function(){
  const form = document.getElementById('empleadoForm');
  if(!form) return;

  form.addEventListener('submit', function(e){
    let errors = [];
    const nombre = form.querySelector('input[name="nombre"]').value.trim();
    const email = form.querySelector('input[name="email"]').value.trim();
    const sexoChecked = form.querySelector('input[name="sexo"]:checked');
    const area = form.querySelector('select[name="area_id"]').value;
    const desc = form.querySelector('textarea[name="descripcion"]').value.trim();
    const rolesChecked = form.querySelectorAll('input[name="roles[]"]:checked');

    if(!nombre) errors.push('El nombre es obligatorio');
    else if(!/^[A-Za-zÀ-ÿ\s]+$/.test(nombre)) errors.push('El nombre solo permite letras y espacios');

    if(!email) errors.push('El email es obligatorio');
    else {
      const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if(!re.test(email)) errors.push('Email inválido');
    }

    if(!sexoChecked) errors.push('Selecciona un sexo');
    if(!area) errors.push('Selecciona un área');
    if(!desc) errors.push('La descripción es obligatoria');

    if(rolesChecked.length === 0) errors.push('Selecciona al menos un rol');

    if(errors.length){
      e.preventDefault();
      alert(errors.join("\n"));
    }
  });
});

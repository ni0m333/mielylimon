// assets/js/main.js
// SPRINT 6 FINAL: UI Profesional, Gestión de Stock y Edición de Precios

const API_BASE = '../backend/'; 
let products = []; 

// --- Configuración SweetAlert2 ---
const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer)
        toast.addEventListener('mouseleave', Swal.resumeTimer)
    }
});

const productsTableBody = document.getElementById('productsTableBody');
const productForm = document.getElementById('productForm');

// Referencias para el Modal de Edición
const editModal = document.getElementById('editModal');
const editForm = document.getElementById('editForm');

document.addEventListener('DOMContentLoaded', () => {
    if (typeof lucide !== 'undefined') lucide.createIcons();

    if (window.location.pathname.includes('dashboard.html')) {
        fetchProducts();
        if(productForm) productForm.addEventListener('submit', addProduct);
        if(editForm) editForm.addEventListener('submit', saveChanges);
    }
});

// --- Funciones CRUD ---

function renderTable() {
    productsTableBody.innerHTML = ''; 
    if (products.length === 0) {
        productsTableBody.innerHTML = `<tr><td colspan="4" class="px-6 py-8 text-center text-gray-500 italic bg-gray-50">No hay productos disponibles.</td></tr>`;
        return;
    }

    products.forEach(product => {
        const row = document.createElement('tr');
        row.className = 'bg-white border-b hover:bg-gray-50 transition duration-150';
        row.innerHTML = `
            <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                <div class="flex items-center gap-2"><i data-lucide="package" class="w-4 h-4 text-yellow-600"></i> ${product.nombre}</div>
            </td>
            <td class="px-6 py-4 text-center">
                <div class="flex items-center justify-center space-x-2">
                    <button onclick="updateStock(${product.id}, 'subtract', '${product.nombre}', ${product.stock})" class="w-8 h-8 rounded-full flex items-center justify-center bg-red-50 text-red-600 hover:bg-red-100 transition-colors" title="- Stock"><i data-lucide="minus" class="w-4 h-4"></i></button>
                    <span class="font-bold text-gray-800 w-12 text-center text-base">${product.stock}</span>
                    <button onclick="updateStock(${product.id}, 'add', '${product.nombre}', ${product.stock})" class="w-8 h-8 rounded-full flex items-center justify-center bg-green-50 text-green-600 hover:bg-green-100 transition-colors" title="+ Stock"><i data-lucide="plus" class="w-4 h-4"></i></button>
                </div>
            </td>
            <td class="px-6 py-4 font-medium text-gray-600">$${parseFloat(product.precio).toFixed(2)}</td>
            <td class="px-6 py-4 text-right space-x-2">
                <!-- Botón Editar -->
                <button onclick="openEditModal(${product.id})" class="text-blue-500 hover:text-blue-700 transition-colors p-1" title="Editar Precio/Nombre">
                    <i data-lucide="edit" class="w-5 h-5"></i>
                </button>
                <!-- Botón Eliminar -->
                <button onclick="deleteProduct(${product.id}, '${product.nombre}')" class="text-gray-400 hover:text-red-600 transition-colors p-1" title="Eliminar">
                    <i data-lucide="trash-2" class="w-5 h-5"></i>
                </button>
            </td>
        `;
        productsTableBody.appendChild(row);
    });
    if (typeof lucide !== 'undefined') lucide.createIcons();
}

// --- Funciones de Carga y Guardado ---

async function fetchProducts() {
    try {
        const response = await fetch(API_BASE + 'listar.php');
        if (!response.ok) throw new Error("Error HTTP " + response.status);
        const result = await response.json();
        
        if (result.success) {
            products = result.data;
            renderTable();
        }
    } catch (error) {
        console.error("Error cargando productos:", error);
    }
}

async function addProduct(event) {
    event.preventDefault();
    const formData = new FormData(productForm);
    try {
        const response = await fetch(API_BASE + 'agregar.php', { method: 'POST', body: formData });
        const result = await response.json();
        if (result.success) {
            Toast.fire({ icon: 'success', title: 'Producto agregado' });
            productForm.reset();
            fetchProducts();
        } else {
            Swal.fire('Error', result.message, 'warning');
        }
    } catch (error) {
        Swal.fire('Error', 'No se pudo agregar el producto.', 'error');
    }
}

async function deleteProduct(id, nombre) {
    const result = await Swal.fire({
        title: '¿Eliminar?',
        text: `Se borrará "${nombre}".`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    });

    if (result.isConfirmed) {
        try {
            const formData = new FormData();
            formData.append('id', id);
            const response = await fetch(API_BASE + 'eliminar.php', { method: 'POST', body: formData });
            const data = await response.json();
            if (data.success) {
                Swal.fire('Eliminado', '', 'success');
                fetchProducts();
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        } catch (error) {
            Swal.fire('Error de red', '', 'error');
        }
    }
}

// --- LÓGICA DE EDICIÓN ---

function openEditModal(id) {
    const product = products.find(p => parseInt(p.id) === parseInt(id));
    if (product) {
        // Llenar campos
        document.getElementById('editId').value = product.id;
        document.getElementById('editNombre').value = product.nombre;
        document.getElementById('editStock').value = product.stock; // Solo lectura
        document.getElementById('editPrecio').value = parseFloat(product.precio).toFixed(2);
        
        // Mostrar Modal (quitando la clase hidden)
        editModal.classList.remove('hidden');
    }
}

function closeEditModal() {
    editModal.classList.add('hidden');
}

async function saveChanges(event) {
    event.preventDefault();
    const formData = new FormData(editForm);
    
    try {
        const response = await fetch(API_BASE + 'editar.php', { method: 'POST', body: formData });
        const result = await response.json();

        if (result.success) {
            closeEditModal();
            Toast.fire({ icon: 'success', title: 'Cambios guardados' });
            fetchProducts();
        } else {
            Swal.fire('Error', result.message, 'error');
        }
    } catch (error) {
        Swal.fire('Error', 'No se pudieron guardar los cambios.', 'error');
    }
}

// --- LÓGICA DE STOCK ---
async function updateStock(id, action, nombre, currentStock) {
    const isAdding = action === 'add';
    const actionText = isAdding ? 'Sumar al Stock' : 'Restar del Stock';
    const confirmBtnColor = isAdding ? '#8BBF3D' : '#d33';
    
    const { value: quantity } = await Swal.fire({
        title: actionText,
        html: `Producto: <b>${nombre}</b><br>Stock actual: ${currentStock}`,
        input: 'number',
        inputAttributes: { min: 1, step: 1 },
        showCancelButton: true,
        confirmButtonText: isAdding ? 'Sumar' : 'Restar',
        confirmButtonColor: confirmBtnColor,
        cancelButtonText: 'Cancelar',
        inputValidator: (value) => {
            if (!value || value <= 0) return 'Ingresa una cantidad válida.';
            if (!isAdding && parseInt(value) > currentStock) return `¡Stock insuficiente! (Máx: ${currentStock})`;
        }
    });

    if (quantity) {
        const endpoint = isAdding ? 'sumar_stock.php' : 'restar_stock.php';
        const formData = new FormData();
        formData.append('id', id);
        formData.append('cantidad', quantity);

        try {
            Swal.showLoading();
            const response = await fetch(API_BASE + endpoint, { method: 'POST', body: formData });
            if (!response.ok) throw new Error(`Error HTTP: ${response.status}`);
            const result = await response.json();

            if (result.success) {
                Toast.fire({ icon: 'success', title: 'Stock actualizado' });
                fetchProducts(); 
            } else {
                Swal.fire('Error', result.message, 'error');
            }
        } catch (error) {
            Swal.fire('Error', `Fallo al conectar con ${endpoint}.`, 'error');
        }
    }
}

// Exponer funciones globales
window.deleteProduct = deleteProduct;
window.updateStock = updateStock;
window.openEditModal = openEditModal;
window.closeEditModal = closeEditModal;
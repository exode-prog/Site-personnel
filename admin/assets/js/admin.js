// Admin Dashboard JavaScript

// Auto-hide flash messages
document.addEventListener('DOMContentLoaded', () => {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-20px)';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });
});

// Confirmation avant suppression
document.querySelectorAll('[data-confirm]').forEach(element => {
    element.addEventListener('click', (e) => {
        if (!confirm(element.dataset.confirm)) {
            e.preventDefault();
        }
    });
});

// Preview d'image avant upload
const imageInputs = document.querySelectorAll('input[type="file"][accept*="image"]');
imageInputs.forEach(input => {
    input.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = (event) => {
                let preview = input.parentElement.querySelector('.image-preview');
                if (!preview) {
                    preview = document.createElement('div');
                    preview.className = 'image-preview';
                    preview.style.marginTop = '1rem';
                    input.parentElement.appendChild(preview);
                }
                preview.innerHTML = `<img src="${event.target.result}" style="max-width: 300px; border-radius: 8px;">`;
            };
            reader.readAsDataURL(file);
        }
    });
});

// Génération automatique de slug
const titreInput = document.querySelector('#titre');
const slugInput = document.querySelector('#slug');

if (titreInput && slugInput) {
    titreInput.addEventListener('input', (e) => {
        if (slugInput.value === '' || slugInput.dataset.auto !== 'false') {
            const slug = generateSlug(e.target.value);
            slugInput.value = slug;
        }
    });
    
    slugInput.addEventListener('input', () => {
        slugInput.dataset.auto = 'false';
    });
}

function generateSlug(text) {
    return text
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
        .trim();
}

// Compteur de caractères pour textarea
document.querySelectorAll('textarea[maxlength]').forEach(textarea => {
    const maxLength = textarea.getAttribute('maxlength');
    const counter = document.createElement('div');
    counter.className = 'char-counter';
    counter.style.textAlign = 'right';
    counter.style.fontSize = '0.875rem';
    counter.style.color = '#64748b';
    counter.style.marginTop = '0.5rem';
    
    textarea.parentElement.appendChild(counter);
    
    const updateCounter = () => {
        const remaining = maxLength - textarea.value.length;
        counter.textContent = `${remaining} caractères restants`;
        if (remaining < 50) {
            counter.style.color = '#ef4444';
        } else {
            counter.style.color = '#64748b';
        }
    };
    
    textarea.addEventListener('input', updateCounter);
    updateCounter();
});

// Validation de formulaire côté client
const forms = document.querySelectorAll('form[data-validate]');
forms.forEach(form => {
    form.addEventListener('submit', (e) => {
        let isValid = true;
        
        // Reset des erreurs précédentes
        form.querySelectorAll('.error-message').forEach(el => el.remove());
        form.querySelectorAll('.form-control').forEach(el => el.style.borderColor = '');
        
        // Validation des champs requis
        form.querySelectorAll('[required]').forEach(field => {
            if (!field.value.trim()) {
                showError(field, 'Ce champ est obligatoire');
                isValid = false;
            }
        });
        
        // Validation des emails
        form.querySelectorAll('input[type="email"]').forEach(field => {
            if (field.value && !isValidEmail(field.value)) {
                showError(field, 'Email invalide');
                isValid = false;
            }
        });
        
        // Validation des URLs
        form.querySelectorAll('input[type="url"]').forEach(field => {
            if (field.value && !isValidUrl(field.value)) {
                showError(field, 'URL invalide');
                isValid = false;
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            // Scroll vers la première erreur
            const firstError = form.querySelector('.error-message');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    });
});

function showError(field, message) {
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.style.color = '#ef4444';
    errorDiv.style.fontSize = '0.875rem';
    errorDiv.style.marginTop = '0.25rem';
    errorDiv.textContent = message;
    
    field.style.borderColor = '#ef4444';
    field.parentElement.appendChild(errorDiv);
}

function isValidEmail(email) {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email);
}

function isValidUrl(url) {
    try {
        new URL(url);
        return true;
    } catch {
        return false;
    }
}

// Table: Tri des colonnes
document.querySelectorAll('.data-table th[data-sortable]').forEach(th => {
    th.style.cursor = 'pointer';
    th.innerHTML += ' <i class="fas fa-sort"></i>';
    
    th.addEventListener('click', () => {
        const table = th.closest('table');
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));
        const index = Array.from(th.parentElement.children).indexOf(th);
        const isAscending = th.dataset.sort !== 'asc';
        
        rows.sort((a, b) => {
            const aValue = a.children[index].textContent.trim();
            const bValue = b.children[index].textContent.trim();
            
            if (!isNaN(aValue) && !isNaN(bValue)) {
                return isAscending ? aValue - bValue : bValue - aValue;
            }
            
            return isAscending 
                ? aValue.localeCompare(bValue)
                : bValue.localeCompare(aValue);
        });
        
        rows.forEach(row => tbody.appendChild(row));
        
        // Mettre à jour l'icône
        table.querySelectorAll('th i').forEach(icon => {
            icon.className = 'fas fa-sort';
        });
        th.querySelector('i').className = isAscending ? 'fas fa-sort-up' : 'fas fa-sort-down';
        th.dataset.sort = isAscending ? 'asc' : 'desc';
    });
});

// Recherche dans les tables
const searchInputs = document.querySelectorAll('[data-table-search]');
searchInputs.forEach(input => {
    const tableId = input.dataset.tableSearch;
    const table = document.getElementById(tableId);
    
    if (table) {
        input.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase();
            const rows = table.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    }
});

// Sélection multiple dans les tables
let selectedRows = [];

document.querySelectorAll('.data-table input[type="checkbox"][data-select]').forEach(checkbox => {
    checkbox.addEventListener('change', (e) => {
        const row = e.target.closest('tr');
        const id = e.target.dataset.id;
        
        if (e.target.checked) {
            row.style.backgroundColor = '#e0f2fe';
            selectedRows.push(id);
        } else {
            row.style.backgroundColor = '';
            selectedRows = selectedRows.filter(rowId => rowId !== id);
        }
        
        updateBulkActions();
    });
});

// Select all checkbox
document.querySelectorAll('input[type="checkbox"][data-select-all]').forEach(checkbox => {
    checkbox.addEventListener('change', (e) => {
        const table = e.target.closest('table');
        const checkboxes = table.querySelectorAll('tbody input[type="checkbox"][data-select]');
        
        checkboxes.forEach(cb => {
            cb.checked = e.target.checked;
            cb.dispatchEvent(new Event('change'));
        });
    });
});

function updateBulkActions() {
    const bulkActions = document.querySelector('.bulk-actions');
    if (bulkActions) {
        if (selectedRows.length > 0) {
            bulkActions.style.display = 'flex';
            bulkActions.querySelector('.selected-count').textContent = selectedRows.length;
        } else {
            bulkActions.style.display = 'none';
        }
    }
}

// Auto-save pour les formulaires longs
const autoSaveForms = document.querySelectorAll('form[data-autosave]');
autoSaveForms.forEach(form => {
    const formId = form.id || 'form_' + Date.now();
    
    // Restaurer les données sauvegardées
    const savedData = localStorage.getItem('autosave_' + formId);
    if (savedData) {
        const data = JSON.parse(savedData);
        Object.keys(data).forEach(name => {
            const field = form.elements[name];
            if (field) {
                field.value = data[name];
            }
        });
    }
    
    // Sauvegarder automatiquement
    let saveTimeout;
    form.addEventListener('input', () => {
        clearTimeout(saveTimeout);
        saveTimeout = setTimeout(() => {
            const data = {};
            new FormData(form).forEach((value, key) => {
                data[key] = value;
            });
            localStorage.setItem('autosave_' + formId, JSON.stringify(data));
        }, 1000);
    });
    
    // Supprimer la sauvegarde après envoi
    form.addEventListener('submit', () => {
        localStorage.removeItem('autosave_' + formId);
    });
});

// Drag & Drop pour upload d'images
const dropZones = document.querySelectorAll('[data-drop-zone]');
dropZones.forEach(zone => {
    const input = zone.querySelector('input[type="file"]');
    
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        zone.addEventListener(eventName, preventDefaults, false);
    });
    
    ['dragenter', 'dragover'].forEach(eventName => {
        zone.addEventListener(eventName, () => zone.classList.add('highlight'), false);
    });
    
    ['dragleave', 'drop'].forEach(eventName => {
        zone.addEventListener(eventName, () => zone.classList.remove('highlight'), false);
    });
    
    zone.addEventListener('drop', (e) => {
        const files = e.dataTransfer.files;
        if (input) {
            input.files = files;
            input.dispatchEvent(new Event('change'));
        }
    });
});

function preventDefaults(e) {
    e.preventDefault();
    e.stopPropagation();
}

// Toast notifications
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${type === 'success' ? '#10b981' : '#ef4444'};
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        z-index: 9999;
        animation: slideIn 0.3s ease;
    `;
    toast.textContent = message;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Ajouter les animations CSS
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

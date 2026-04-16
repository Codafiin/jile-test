/**
 * Scripts JavaScript pour l'application de gestion scolaire
 */

// Attendre que le DOM soit chargé
document.addEventListener('DOMContentLoaded', function() {
    
    // ============================================
    // Menu mobile
    // ============================================
    const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
    const navMenu = document.querySelector('.nav-menu');
    
    if (mobileMenuBtn && navMenu) {
        mobileMenuBtn.addEventListener('click', function() {
            navMenu.classList.toggle('active');
        });
    }
    
    // ============================================
    // Fermeture des alertes automatiquement
    // ============================================
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.3s ease';
            setTimeout(function() {
                alert.remove();
            }, 300);
        }, 5000);
    });
    
    // ============================================
    // Validation de formulaire
    // ============================================
    const forms = document.querySelectorAll('form[data-validate]');
    forms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            if (!validateForm(form)) {
                e.preventDefault();
            }
        });
    });
    
    // ============================================
    // Confirmation avant suppression
    // ============================================
    const deleteButtons = document.querySelectorAll('[data-confirm-delete]');
    deleteButtons.forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            const message = this.getAttribute('data-confirm-delete') || 'Êtes-vous sûr de vouloir supprimer cet élément ?';
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });
    
    // ============================================
    // Upload de fichiers avec prévisualisation
    // ============================================
    const fileInputs = document.querySelectorAll('input[type="file"][data-preview]');
    fileInputs.forEach(function(input) {
        input.addEventListener('change', function() {
            const previewId = this.getAttribute('data-preview');
            const preview = document.getElementById(previewId);
            
            if (preview && this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    if (preview.tagName === 'IMG') {
                        preview.src = e.target.result;
                    } else {
                        preview.innerHTML = '<p>Fichier sélectionné: ' + this.files[0].name + '</p>';
                    }
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    });
    
    // ============================================
    // Recherche en temps réel dans les tableaux
    // ============================================
    const searchInputs = document.querySelectorAll('input[data-table-search]');
    searchInputs.forEach(function(input) {
        input.addEventListener('keyup', function() {
            const tableId = this.getAttribute('data-table-search');
            const table = document.getElementById(tableId);
            const searchTerm = this.value.toLowerCase();
            
            if (table) {
                filterTable(table, searchTerm);
            }
        });
    });
    
    // ============================================
    // Tri des colonnes de tableau
    // ============================================
    const sortableHeaders = document.querySelectorAll('th[data-sortable]');
    sortableHeaders.forEach(function(header) {
        header.addEventListener('click', function() {
            const table = this.closest('table');
            const columnIndex = Array.from(this.parentNode.children).indexOf(this);
            sortTable(table, columnIndex);
        });
    });
    
    // ============================================
    // Modales
    // ============================================
    const modalTriggers = document.querySelectorAll('[data-modal]');
    modalTriggers.forEach(function(trigger) {
        trigger.addEventListener('click', function() {
            const modalId = this.getAttribute('data-modal');
            const modal = document.getElementById(modalId);
            if (modal) {
                openModal(modal);
            }
        });
    });
    
    const modalCloses = document.querySelectorAll('.modal-close, .modal-overlay');
    modalCloses.forEach(function(close) {
        close.addEventListener('click', function() {
            const modal = this.closest('.modal');
            if (modal) {
                closeModal(modal);
            }
        });
    });
    
    // ============================================
    // Onglets
    // ============================================
    const tabContainers = document.querySelectorAll('.tabs');
    tabContainers.forEach(function(container) {
        const tabs = container.querySelectorAll('.tab-link');
        const contents = container.querySelectorAll('.tab-content');
        
        tabs.forEach(function(tab) {
            tab.addEventListener('click', function() {
                const target = this.getAttribute('data-tab');
                
                // Désactiver tous les onglets
                tabs.forEach(t => t.classList.remove('active'));
                contents.forEach(c => c.classList.remove('active'));
                
                // Activer l'onglet ciblé
                this.classList.add('active');
                const content = container.querySelector('#' + target);
                if (content) {
                    content.classList.add('active');
                }
            });
        });
    });
    
    // ============================================
    // Compteur de caractères pour textarea
    // ============================================
    const textareas = document.querySelectorAll('textarea[data-max-length]');
    textareas.forEach(function(textarea) {
        const maxLength = parseInt(textarea.getAttribute('data-max-length'));
        const counter = document.createElement('div');
        counter.className = 'char-counter';
        counter.style.textAlign = 'right';
        counter.style.fontSize = '0.875rem';
        counter.style.color = '#6b7280';
        counter.style.marginTop = '0.25rem';
        
        textarea.parentNode.appendChild(counter);
        
        const updateCounter = function() {
            const remaining = maxLength - textarea.value.length;
            counter.textContent = remaining + ' caractères restants';
            
            if (remaining < 0) {
                counter.style.color = '#ef4444';
            } else if (remaining < 20) {
                counter.style.color = '#f59e0b';
            } else {
                counter.style.color = '#6b7280';
            }
        };
        
        textarea.addEventListener('input', updateCounter);
        updateCounter();
    });
    
    // ============================================
    // Notifications - Marquer comme lu
    // ============================================
    const notificationItems = document.querySelectorAll('.notification-item');
    notificationItems.forEach(function(item) {
        item.addEventListener('click', function() {
            const notificationId = this.getAttribute('data-notification-id');
            if (notificationId) {
                markNotificationAsRead(notificationId);
            }
        });
    });
    
    // ============================================
    // Auto-complétion pour les recherches
    // ============================================
    const autocompleteInputs = document.querySelectorAll('input[data-autocomplete-url]');
    autocompleteInputs.forEach(function(input) {
        let debounceTimer;
        
        input.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            
            debounceTimer = setTimeout(() => {
                const query = this.value;
                const url = this.getAttribute('data-autocomplete-url');
                const resultsId = this.getAttribute('data-autocomplete-results');
                
                if (query.length >= 2) {
                    fetchAutocompleteResults(url, query, resultsId);
                }
            }, 300);
        });
    });
    
});

// ============================================
// Fonctions utilitaires
// ============================================

/**
 * Valider un formulaire
 */
function validateForm(form) {
    let isValid = true;
    const requiredFields = form.querySelectorAll('[required]');
    
    requiredFields.forEach(function(field) {
        if (!field.value.trim()) {
            isValid = false;
            field.classList.add('error');
            
            // Afficher un message d'erreur
            showError(field, 'Ce champ est obligatoire');
        } else {
            field.classList.remove('error');
        }
        
        // Validation email
        if (field.type === 'email' && field.value) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(field.value)) {
                isValid = false;
                showError(field, 'Adresse email invalide');
            }
        }
    });
    
    return isValid;
}

/**
 * Afficher une erreur sur un champ
 */
function showError(field, message) {
    const errorDiv = document.createElement('div');
    errorDiv.className = 'field-error';
    errorDiv.style.color = '#ef4444';
    errorDiv.style.fontSize = '0.875rem';
    errorDiv.style.marginTop = '0.25rem';
    errorDiv.textContent = message;
    
    // Supprimer les erreurs existantes
    const existingError = field.parentNode.querySelector('.field-error');
    if (existingError) {
        existingError.remove();
    }
    
    field.parentNode.appendChild(errorDiv);
}

/**
 * Filtrer un tableau
 */
function filterTable(table, searchTerm) {
    const rows = table.querySelectorAll('tbody tr');
    
    rows.forEach(function(row) {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
}

/**
 * Trier un tableau
 */
function sortTable(table, columnIndex) {
    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    const header = table.querySelectorAll('th')[columnIndex];
    const isAscending = !header.classList.contains('asc');
    
    // Retirer les classes de tri existantes
    table.querySelectorAll('th').forEach(th => {
        th.classList.remove('asc', 'desc');
    });
    
    // Ajouter la nouvelle classe de tri
    header.classList.add(isAscending ? 'asc' : 'desc');
    
    // Trier les lignes
    rows.sort((a, b) => {
        const aText = a.children[columnIndex].textContent.trim();
        const bText = b.children[columnIndex].textContent.trim();
        
        // Essayer de comparer comme des nombres
        const aNum = parseFloat(aText);
        const bNum = parseFloat(bText);
        
        if (!isNaN(aNum) && !isNaN(bNum)) {
            return isAscending ? aNum - bNum : bNum - aNum;
        }
        
        // Comparer comme des chaînes
        return isAscending 
            ? aText.localeCompare(bText, 'fr')
            : bText.localeCompare(aText, 'fr');
    });
    
    // Réinsérer les lignes triées
    rows.forEach(row => tbody.appendChild(row));
}

/**
 * Ouvrir une modale
 */
function openModal(modal) {
    modal.classList.add('active');
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

/**
 * Fermer une modale
 */
function closeModal(modal) {
    modal.classList.remove('active');
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

/**
 * Marquer une notification comme lue
 */
function markNotificationAsRead(notificationId) {
    fetch('/api/notifications/mark-read.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ id: notificationId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const item = document.querySelector(`[data-notification-id="${notificationId}"]`);
            if (item) {
                item.classList.add('read');
            }
        }
    })
    .catch(error => console.error('Erreur:', error));
}

/**
 * Récupérer des résultats d'auto-complétion
 */
function fetchAutocompleteResults(url, query, resultsId) {
    const resultsContainer = document.getElementById(resultsId);
    if (!resultsContainer) return;
    
    fetch(url + '?q=' + encodeURIComponent(query))
        .then(response => response.json())
        .then(data => {
            displayAutocompleteResults(resultsContainer, data);
        })
        .catch(error => console.error('Erreur:', error));
}

/**
 * Afficher les résultats d'auto-complétion
 */
function displayAutocompleteResults(container, results) {
    container.innerHTML = '';
    
    if (results.length === 0) {
        container.style.display = 'none';
        return;
    }
    
    const ul = document.createElement('ul');
    ul.style.listStyle = 'none';
    ul.style.padding = '0';
    ul.style.margin = '0';
    ul.style.border = '1px solid #e5e7eb';
    ul.style.borderRadius = '0.375rem';
    ul.style.marginTop = '0.25rem';
    ul.style.maxHeight = '200px';
    ul.style.overflowY = 'auto';
    ul.style.backgroundColor = 'white';
    ul.style.boxShadow = '0 4px 6px -1px rgba(0, 0, 0, 0.1)';
    
    results.forEach(result => {
        const li = document.createElement('li');
        li.style.padding = '0.5rem 0.75rem';
        li.style.cursor = 'pointer';
        li.textContent = result.label;
        
        li.addEventListener('click', function() {
            const input = container.previousElementSibling;
            input.value = result.value || result.label;
            container.innerHTML = '';
            container.style.display = 'none';
        });
        
        li.addEventListener('mouseenter', function() {
            this.style.backgroundColor = '#f3f4f6';
        });
        
        li.addEventListener('mouseleave', function() {
            this.style.backgroundColor = 'white';
        });
        
        ul.appendChild(li);
    });
    
    container.appendChild(ul);
    container.style.display = 'block';
}

/**
 * Afficher un message toast
 */
function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.style.position = 'fixed';
    toast.style.bottom = '20px';
    toast.style.right = '20px';
    toast.style.padding = '1rem 1.5rem';
    toast.style.borderRadius = '0.5rem';
    toast.style.backgroundColor = type === 'success' ? '#10b981' : 
                                   type === 'error' ? '#ef4444' : 
                                   type === 'warning' ? '#f59e0b' : '#3b82f6';
    toast.style.color = 'white';
    toast.style.boxShadow = '0 10px 15px -3px rgba(0, 0, 0, 0.1)';
    toast.style.zIndex = '9999';
    toast.style.animation = 'slideIn 0.3s ease';
    toast.textContent = message;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transition = 'opacity 0.3s ease';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

/**
 * Charger du contenu via AJAX
 */
function loadContent(url, targetId) {
    const target = document.getElementById(targetId);
    if (!target) return;
    
    target.innerHTML = '<div class="loading">Chargement...</div>';
    
    fetch(url)
        .then(response => response.text())
        .then(html => {
            target.innerHTML = html;
        })
        .catch(error => {
            target.innerHTML = '<div class="alert alert-error">Erreur de chargement</div>';
            console.error('Erreur:', error);
        });
}

/**
 * Exporter un tableau en CSV
 */
function exportTableToCSV(tableId, filename) {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    let csv = [];
    const rows = table.querySelectorAll('tr');
    
    rows.forEach(row => {
        const cols = row.querySelectorAll('td, th');
        const rowData = [];
        
        cols.forEach(col => {
            let data = col.textContent.trim();
            data = data.replace(/"/g, '""');
            rowData.push('"' + data + '"');
        });
        
        csv.push(rowData.join(','));
    });
    
    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = filename;
    link.click();
}

<template>
    <div class="contactspage page">
        <div class="ctt-header">
            <h1 class="ctt-title">Contatos</h1>
            <form @submit.prevent="Contatos.searchContacts()" class="header-actions">
                <input type="text" v-model="searchQuery" aria-label="Pesquisar contatos" placeholder="Pesquisar contatos…" class="search-input" />
                <button type="submit" class="btn-search">
                    <AppIcon name="search" :size="16" /> Buscar
                </button>
                <button type="button" v-if="Login.verifPerm(16)" @click="Contatos.openAddContact()" class="btn-add btn-primary">
                    <AppIcon name="plus" :size="16" /> Novo Contato
                </button>
            </form>
        </div>
        <div class="ctt-body soft-panel scroll-blue">
            <div v-if="isLoading" class="loading-indicator ctt-loading">
                <div class="spinner"></div>
                <p class="muted">Buscando…</p>
            </div>
            <div v-else class="contacts-list">
                <div class="ctt-sortbar">
                    <button type="button" class="btn-quiet" @click="Contatos.sortContacts()">
                        Contato <AppIcon name="sort" :size="15" />
                    </button>
                </div>
                <section v-for="contact in contacts" :key="contact.name" class="ctt-group">
                    <div class="ctt-group-head">
                        <h2>{{ contact.name }}</h2>
                        <button type="button" class="btn-icon sm" title="Adicionar contato a este nome" aria-label="Adicionar contato a este nome" @click="Contatos.openAddContact(contact)"><AppIcon name="plus" :size="15" /></button>
                    </div>
                    <ul class="ctt-rows">
                        <li v-for="c in contact.contacts" :key="c.id" class="ctt-row">
                            <div class="ctt-actions">
                                <button v-if="validarTelefone(c.phone) === 'phone'" type="button" class="btn-icon sm" title="WhatsApp" aria-label="Enviar WhatsApp" @click="Contatos.sendWhatsapp(c)">
                                    <AppIcon name="phone" :size="15" />
                                </button>
                                <button v-else-if="validarTelefone(c.phone) === 'email'" type="button" class="btn-icon sm" title="E-mail" aria-label="Enviar e-mail" @click="Contatos.sendEmail(c)">
                                    <AppIcon name="mail" :size="15" />
                                </button>
                                <button v-else type="button" class="btn-icon sm" title="Ver informação original" aria-label="Ver informação original" @click="c.isOriginalVisible = !c.isOriginalVisible">
                                    <AppIcon name="info" :size="15" />
                                </button>
                            </div>
                            <div v-if="c.isOriginalVisible" class="client-contact ctt-original-info">
                                <div class="ctt-number">{{ c.original.replace(/;+/g, "\n") }}</div>
                            </div>
                            <div v-else class="client-contact">
                                <div class="ctt-number mono">{{ c.phone }}</div>
                                <div v-if="c.annotation" class="ctt-annotation"> obs: {{ c.annotation }}</div>
                            </div>
                            <div class="ctt-actions end">
                                <button v-if="validarTelefone(c.phone)" type="button" class="btn-icon sm btn-quiet" title="Ver informação original" aria-label="Ver informação original" @click="c.isOriginalVisible = !c.isOriginalVisible">
                                    <AppIcon name="info" :size="15" />
                                </button>
                                <button v-if="Login.verifPerm(15)" type="button" class="btn-icon sm btn-quiet" title="Editar" aria-label="Editar contato" @click="startEditing(c)">
                                    <AppIcon name="edit" :size="15" />
                                </button>
                                <button v-if="Login.verifPerm(17)" type="button" class="btn-icon sm btn-quiet btn-danger" title="Excluir" aria-label="Excluir contato" @click="Contatos.deleteContact(c)">
                                    <AppIcon name="trash" :size="15" />
                                </button>
                            </div>
                        </li>
                    </ul>
                </section>
                <p v-if="!contacts || contacts.length === 0" class="no-results">Nenhum contato encontrado. Utilize a busca acima.</p>
            </div>
        </div>
        
        <!-- Add Contact Modal -->
        <div v-if="isAddModalOpen" class="modal-overlay" role="dialog" aria-modal="true" aria-labelledby="ctt-add-title">
            <div class="modal-content">
                <h3 id="ctt-add-title">Novo Contato</h3>
                <form @submit.prevent="Contatos.saveNewContact()">
                    <div class="form-group">
                        <label for="ctt-add-name">Nome Principal</label>
                        <input id="ctt-add-name" type="text" v-model="newContactName" placeholder="Ex: João da Silva" required :readOnly="addingOnExisting" />
                    </div>
                    <div class="form-group">
                        <label for="ctt-add-phone">Contato</label>
                        <input id="ctt-add-phone" type="tel" v-model="newContactPhone" :class="{'numero-errado': !validarTelefone(newContactPhone)}" :aria-invalid="!validarTelefone(newContactPhone)" required />
                    </div>
                    <div class="form-group">
                        <label for="ctt-add-note">Anotação</label>
                        <input id="ctt-add-note" type="text" v-model="newContactAnnotation" placeholder="Ex: Empresa ou Funcionario" />
                    </div>
                    <div class="modal-actions">
                        <button type="button" class="btn-cancel" @click="Contatos.closeAddContact()">Cancelar</button>
                        <button type="submit" class="btn-confirm btn-primary">Salvar</button>
                    </div>
                </form>
            </div>
        </div>
        <!-- Edit Contact Modal -->
        <div v-if="isEditModalOpen" class="modal-overlay" role="dialog" aria-modal="true" aria-labelledby="ctt-edit-title">
            <div class="modal-content">
                <h3 id="ctt-edit-title">Editando o Contato: {{editing_contact.old_name}}</h3>
                <form @submit.prevent="Contatos.editContact(editing_contact); cancelEditing()">
                    <div class="form-group">
                        <label for="ctt-edit-name">Nome Principal</label>
                        <input id="ctt-edit-name" type="text" v-model="editing_contact.name" placeholder="Ex: João da Silva" required />
                    </div>
                    <div class="form-group">
                        <label for="ctt-edit-phone">Contato</label>
                        <input id="ctt-edit-phone" type="tel" :class="{'numero-errado': !validarTelefone(editing_contact.phone)}" :aria-invalid="!validarTelefone(editing_contact.phone)" v-model="editing_contact.phone" required />
                    </div>
                    <div class="form-group">
                        <label for="ctt-edit-note">Anotação</label>
                        <input id="ctt-edit-note" type="text" v-model="editing_contact.annotation" placeholder="Ex: Empresa ou Funcionario" />
                    </div>
                    <div class="modal-actions">
                        <button type="button" class="btn-cancel" @click="cancelEditing()">Cancelar</button>
                        <button type="submit" class="btn-confirm btn-primary">Salvar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script>
import { validarContato } from '@/frontend/scripts/utils';
import Contatos from '../../frontend/scripts/Janelas/contatos/Contatos';
import Login from '@/frontend/scripts/Janelas/login/Login';
import AppIcon from '../AppIcon.vue';

export default {
    name: 'TelaContatos',
    components: { AppIcon },
    data() {
        return {
            Login,
            Contatos,
            searchQuery: Contatos.searchQuery_,
            contacts: Contatos.contacts_,
            isLoading: Contatos.isLoading_,
            isAddModalOpen: Contatos.isAddModalOpen_,
            newContactName: Contatos.newContactName_,
            newContactPhone: Contatos.newContactPhone_,
            newContactAnnotation: Contatos.newContactAnnotation_,
            addingOnExisting: Contatos.addingOnExisting_,
            validarTelefone: validarContato,

            isEditModalOpen: false,
            editing_contact: null,
        }
    },
    methods: {
        startEditing(contact) {
            this.isEditModalOpen = true;
            this.editing_contact = {...contact};
            this.editing_contact.old_name = this.editing_contact.name 
        },
        cancelEditing() {
            this.isEditModalOpen = false;
            this.editing_contact = null;
        }
    }
}
</script>

<style scoped>
.contactspage { overflow: hidden; }

.ctt-header {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: var(--space-sm);
}

.header-actions {
    display: flex;
    flex: 1 1 28rem;
    flex-wrap: wrap;
    justify-content: flex-end;
    gap: var(--space-xs);
    max-width: 44rem;
}

.search-input { flex: 1 1 14rem; min-width: 0; }

.ctt-body {
    flex: 1 1 auto;
    min-height: 0;
    padding: 0;
}

.ctt-loading { flex-direction: column; gap: var(--space-xs); min-height: 140px; }

.ctt-sortbar {
    position: sticky;
    top: 0;
    z-index: var(--z-base);
    padding: var(--space-2xs) var(--space-xs);
    background: var(--color-surface);
    border-bottom: var(--rule-hair) solid var(--color-rule);
}
.ctt-sortbar button { color: var(--color-muted); font-size: var(--text-xs); min-height: 30px; padding: 0 var(--space-xs); }
.ctt-sortbar button:hover { color: var(--color-ink); }

.ctt-group { border-bottom: var(--rule-hair) solid var(--color-rule); }
.ctt-group:last-of-type { border-bottom: 0; }

.ctt-group-head {
    display: flex;
    align-items: center;
    gap: var(--space-xs);
    padding: var(--space-sm) var(--space-md) var(--space-2xs);
}
.ctt-group-head h2 {
    font-size: var(--text-md);
    letter-spacing: -0.01em;
    user-select: text;
    text-wrap: balance;
}

.ctt-rows { list-style: none; margin: 0; padding: 0 0 var(--space-xs); }

.ctt-row {
    display: grid;
    grid-template-columns: auto minmax(0, 1fr) auto;
    align-items: center;
    gap: var(--space-sm);
    padding: var(--space-2xs) var(--space-md);
    transition: background-color var(--dur-micro) var(--ease-out);
}
.ctt-row:hover { background: var(--color-paper-2); }

.ctt-actions { display: flex; gap: var(--space-2xs); }

.client-contact { min-width: 0; user-select: text; }
.client-contact.ctt-original-info {
    padding: var(--space-xs) var(--space-sm);
    border-radius: var(--radius-input);
    background: var(--color-paper-2);
}

.ctt-number { white-space: break-spaces; overflow-wrap: anywhere; color: var(--color-ink); }
.ctt-annotation { color: var(--color-muted); font-size: var(--text-xs); }

.no-results {
    padding: var(--space-xl) var(--space-md);
    color: var(--color-muted);
    text-align: center;
    max-width: none;
}

.modal-overlay {
    position: fixed;
    inset: 0;
    z-index: var(--z-modal);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: var(--space-md);
    background: var(--color-scrim);
}

.modal-content {
    display: block;
    width: 100%;
    max-width: 420px;
    padding: var(--space-lg);
    border: var(--rule-hair) solid var(--color-rule);
    border-radius: var(--radius-card);
    background: var(--color-surface);
    box-shadow: var(--shadow-card);
}

.modal-content h3 { margin-bottom: var(--space-md); font-size: var(--text-lg); }

.form-group { display: grid; gap: var(--space-2xs); margin-bottom: var(--space-sm); }
.form-group label { color: var(--color-muted); font: 500 var(--text-xs)/1.3 var(--font-body); }
.form-group input { width: 100%; }

.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: var(--space-xs);
    margin-top: var(--space-lg);
}

.numero-errado,
.numero-errado:hover { border-color: var(--color-error) !important; }
.numero-errado:focus-visible { outline-color: var(--color-error); }

@media (max-width: 40rem) {
    .ctt-row { grid-template-columns: auto minmax(0, 1fr); }
    .ctt-actions.end { grid-column: 2; }
}
</style>

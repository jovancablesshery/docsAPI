@extends('layout.app')

@section('title', 'Detail API')

@push('meta')
    <meta name="character-id" content="{{ $character->id }}">
@endpush

@section('content')
        <div class="postman-container">
        <div class="request-panel">
            <div class="url-box">
                <div class="method-select-wrapper">
                    <select name="method" class="method-select">
                        <option value="GET">GET</option>
                        <option value="POST">POST</option>
                        <option value="PUT">PUT</option>
                        <option value="PATCH">PATCH</option>
                        <option value="DELETE">DELETE</option>
                    </select>
                </div>
                <div class="url-input-wrapper">
                    <input type="text" value="{{ $character->name }}" class="url-input" name="url">
                </div>
                <button type="button" class="btn btn-success me-3 save-btn">Save</button>
                <button type="button" class="btn btn-primary send-btn">Send</button>
            </div>

            <div class="tabs">
                <button class="tab-btn active" data-tab="params">Params</button>
                <button class="tab-btn" data-tab="auth">Authorization</button>
                <button class="tab-btn" data-tab="headers">Headers</button>
                <button class="tab-btn" data-tab="body">Body</button>
                <button class="tab-btn" data-tab="scripts">Scripts</button>
            </div>

            <div class="tab-content">
                <div id="params" class="tab-pane active">
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th></th><th>Key</th><th>Value</th><th>Description</th><th></th>
                                </tr>
                            </thead>
                            <tbody id="params-table-body"></tbody>
                        </table>
                    </div>
                    <button id="add-param-row" class="btn">Tambahkan Baris</button>
                </div>

                <div id="auth" class="tab-pane">
                    <div class="auth-type-section">
                        <label for="auth-select">Type</label>
                        <select id="auth-select" class="btn">
                            <option value="no-auth" selected>No Auth</option>
                            <option value="basic-auth">Basic Auth</option>
                            <option value="bearer-token">Bearer Token</option>
                        </select>
                    </div>
                    <div id="auth-content-no-auth" class="auth-content active">
                        <p>This request does not use any authorization.</p>
                    </div>
                    <div id="auth-content-basic-auth" class="auth-content">
                        <div class="auth-row">
                            <label>Username</label>
                            <input type="text" class="auth-input">
                        </div>
                        <div class="auth-row">
                            <label>Password</label>
                            <input type="text" class="auth-input">
                        </div>
                    </div>
                    <div id="auth-content-bearer-token" class="auth-content">
                            <div class="auth-row">
                                <label>Token</label>
                                <input type="text" class="auth-input" placeholder="Token">
                            </div>
                    </div>
                </div>

                <div id="headers" class="tab-pane">
                    <div class="header-options">
                        <button id="toggle-auto-headers" class="btn">Hide Auto-generated</button>
                    </div>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th></th><th>Key</th><th>Value</th><th>Description</th><th></th>
                                </tr>
                            </thead>
                            <tbody id="headers-table-body">
                                @if(isset($autoHeaders))
                                    @foreach($autoHeaders as $header)
                                    <tr class="auto-header-row">
                                        <td><input type="checkbox" checked></td>
                                        <td><input type="text" value="{{ $header->key }}" readonly></td>
                                        <td><input type="text" value="{{ $header->value }}" readonly></td>
                                        <td><input type="text" value="{{ $header->description }}" readonly></td>
                                        <td></td>
                                    </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                    <button id="add-header-row" class="btn">Tambahkan Baris</button>
                </div>

                <div id="body" class="tab-pane">
                    <div class="radio-options">
                        <label><input type="radio" name="body-type" value="none" checked> none</label>
                        <label><input type="radio" name="body-type" value="form-data"> form-data</label>
                        <label><input type="radio" name="body-type" value="x-www-form-urlencoded"> x-www-form-urlencoded</label>
                        <label><input type="radio" name="body-type" value="raw"> raw</label>
                        <label><input type="radio" name="body-type" value="binary"> binary</label>
                        <label><input type="radio" name="body-type" value="graphql"> GraphQL</label>
                    </div>

                    <div id="body-content-none" class="body-content active">
                        <div class="body-content-message"><p>This request does not have a body.</p></div>
                    </div>
                    <div id="body-content-form-data" class="body-content">
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th></th><th>Key</th><th>Value</th><th>Description</th><th></th>
                                    </tr>
                                </thead>
                                <tbody id="form-data-table-body"></tbody>
                            </table>
                        </div>
                        <button id="add-form-data-row" class="btn">Tambahkan Baris</button>
                    </div>
                        <div id="body-content-x-www-form-urlencoded" class="body-content">
                            <div class="table-container">
                                <table>
                                    <thead>
                                        <tr>
                                            <th></th><th>Key</th><th>Value</th><th>Description</th><th></th>
                                        </tr>
                                    </thead>
                                    <tbody id="url-encoded-table-body"></tbody>
                                </table>
                            </div>
                            <button id="add-url-encoded-row" class="btn">Tambahkan Baris</button>
                        </div>
                    <div id="body-content-raw" class="body-content">
                        <div class="raw-controls">
                            <select class="raw-lang-selector btn">
                                <option>JSON</option><option>Text</option><option>XML</option><option>HTML</option><option>JavaScript</option>
                            </select>
                        </div>
                        <textarea class="raw-textarea" placeholder="Enter raw body data here..."></textarea>
                    </div>
                    <div id="body-content-binary" class="body-content">
                        <div class="file-input-wrapper">
                            <button class="btn" onclick="document.getElementById('binary-file-input').click()">Select File</button>
                            <span class="file-name-display">No file selected</span>
                            <input type="file" id="binary-file-input" hidden>
                        </div>
                    </div>
                    <div id="body-content-graphql" class="body-content">
                        <div class="graphql-container">
                            <div>
                                <h4>Query</h4>
                                <textarea class="raw-textarea" placeholder="Tulis query GraphQL di sini..."></textarea>
                            </div>
                            <div>
                                    <h4>GraphQL Variables</h4>
                                <textarea class="raw-textarea" placeholder="{&#10;  &quot;limit&quot;: 10&#10;}"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="scripts" class="tab-pane">
                    <div class="scripts-container">
                        <div class="scripts-nav">
                            <button class="scripts-nav-btn" data-script-tab="pre-request">Pre-request</button>
                            <button class="scripts-nav-btn active" data-script-tab="post-response">Post-response</button>
                        </div>
                        <div class="scripts-content">
                            <div id="script-pane-pre-request" class="script-pane">
                                <textarea class="raw-textarea" placeholder="Jalankan JavaScript sebelum request dikirim..."></textarea>
                            </div>
                            <div id="script-pane-post-response" class="script-pane active">
                                <textarea class="raw-textarea" placeholder="Gunakan JavaScript untuk menulis tes..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="resize-handle"></div>

        <div class="response-panel">
            <div class="response-header">
                <h4>Response</h4>
            </div>
            <div class="response-content">
                <div class="empty-response-placeholder">
                    <svg width="80" height="80" viewBox="0 0 64 64" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M42.222 3.11L49.778 10.667L45.556 14.889L38 7.333L42.222 3.11ZM26.667 13.333C26.667 10.311 29.111 8 32 8C34.889 8 37.333 10.311 37.333 13.333C37.333 16.356 34.889 18.667 32 18.667C29.111 18.667 26.667 16.356 26.667 13.333ZM56 26.667C56 22.844 52.444 20 48 20H40.222C39.111 22.133 36.889 23.644 34.133 23.867C33.422 23.978 32.711 24 32 24C31.289 24 30.578 23.978 29.867 23.867C27.111 23.644 24.889 22.133 23.778 20H16C11.556 20 8 22.844 8 26.667V42.667C8 44.8 9.0667 46.667 10.667 48L16 53.333V60H21.333V53.333L26.667 48H37.333L42.667 53.333V60H48V53.333L53.333 48C54.933 46.667 56 44.8 56 42.667V26.667Z"
                                fill="#D1D5DB" />
                    </svg>
                    <p>Click Send to get a response</p>
                </div>
            </div>
        </div>

        <script>
    
            function escapeHtml(str) {
            if (str === null || str === undefined) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');
        }

        function getJsonHeaders(csrfToken) {
            let headers = {
                'Content-Type': 'application/json',
            };
            if (csrfToken) {
                headers['X-CSRF-TOKEN'] = csrfToken;
            }
            return headers;
        }

        function createRow(data = {}, isFormData = false) {
            const tr = document.createElement('tr');
            const key = data.key || '';
            const value = data.value || '';
            const description = data.description || '';
            const enabled = data.enabled !== false; 
            const type = data.type || 'text';

            let valueCellHTML = `<td><input type="text" placeholder="Value" value="${escapeHtml(value)}"></td>`;

            if (isFormData) {
                const isFile = type === 'file';
                const fileNameDisplay = isFile ? escapeHtml(value) : ''; 
                
                valueCellHTML = `
                    <td>
                        <div class="form-data-value-cell">
                            <select class="value-type-selector">
                                <option value="text" ${!isFile ? 'selected' : ''}>Text</option>
                                <option value="file" ${isFile ? 'selected' : ''}>File</option>
                            </select>
                            <div class="value-input-wrapper">
                                <input type="text" placeholder="Value" class="text-value-input" value="${escapeHtml(value)}" style="display: ${isFile ? 'none' : 'block'};">
                                <label class="file-value-input" style="display: ${isFile ? 'block' : 'none'};">
                                    <span class="file-selector-btn">Select File</span>
                                    <input type="file" hidden>
                                    <span class="file-name-display">${fileNameDisplay}</span>
                                </label>
                            </div>
                        </div>
                    </td>
                `;
            }
            
            tr.innerHTML = `
                <td><input type="checkbox" ${enabled ? 'checked' : ''}></td>
                <td><input type="text" placeholder="Key" value="${escapeHtml(key)}"></td>
                ${valueCellHTML}
                <td><input type="text" placeholder="Description" value="${escapeHtml(description)}"></td>
                <td><button class="delete-row-btn" type="button">&times;</button></td>
            `;

            const delBtn = tr.querySelector('.delete-row-btn');
            if (delBtn) delBtn.addEventListener('click', () => tr.remove());

            if (isFormData) {
                const selector = tr.querySelector('.value-type-selector');
                const fileInput = tr.querySelector('input[type="file"]');

                if (selector) {
                    selector.addEventListener('change', (e) => {
                        const textInput = tr.querySelector('.text-value-input');
                        const fileInputLabel = tr.querySelector('.file-value-input');
                        const isFileSelected = e.target.value === 'file';
                        
                        if (textInput) {
                            textInput.style.display = isFileSelected ? 'none' : 'block';
                            if (isFileSelected) textInput.value = ''; 
                        }
                        if (fileInputLabel) fileInputLabel.style.display = isFileSelected ? 'block' : 'none';
                        
                        if (!isFileSelected && fileInput) {
                            fileInput.value = ''; 
                            const fileNameDisplay = tr.querySelector('.file-name-display');
                            if (fileNameDisplay) fileNameDisplay.textContent = '';
                        }
                    });
                }

                if (fileInput) {
                    fileInput.addEventListener('change', (e) => {
                        const fileNameDisplay = tr.querySelector('.file-name-display');
                        const fileName = e.target.files.length > 0 ? e.target.files[0].name : '';
                        if (fileNameDisplay) fileNameDisplay.textContent = fileName;
                    });
                }
            }

            return tr;
        }

        function collectTableData(tableBodyId) {
            const rows = document.querySelectorAll(`#${tableBodyId} tr:not(.auto-header-row)`);
            const data = [];
            const isFormData = tableBodyId === 'form-data-table-body'; 

            rows.forEach(row => {
                const checkbox = row.querySelector('input[type="checkbox"]');
                const keyInput = row.querySelector('td:nth-child(2) input'); 
                
                if (!keyInput || keyInput.value.trim() === '') {
                    return; 
                }
                
                const rowData = {
                    key: keyInput.value,
                    enabled: checkbox ? checkbox.checked : false,
                };

                if (isFormData) {
                    const typeSelector = row.querySelector('.value-type-selector');
                    const isFile = typeSelector && typeSelector.value === 'file';
                    rowData.type = typeSelector ? typeSelector.value : 'text';

                    if (isFile) {
                        const fileInput = row.querySelector('input[type="file"]');
                        const fileNameDisplay = row.querySelector('.file-name-display');
                        rowData.value = fileInput && fileInput.files.length > 0 
                                        ? fileInput.files[0].name 
                                        : (fileNameDisplay ? fileNameDisplay.textContent : ''); 
                    } else {
                        const textInput = row.querySelector('.text-value-input'); 
                        rowData.value = textInput ? textInput.value : '';
                    }

                    const descriptionInput = row.querySelector('td:nth-child(4) input'); 
                    rowData.description = descriptionInput ? descriptionInput.value : '';
                    
                } else {
                    const inputs = row.querySelectorAll('input[type="text"]');
                    rowData.value = inputs[1] ? inputs[1].value : '';
                    rowData.description = inputs[2] ? inputs[2].value : '';
                }
                
                data.push(rowData);
            });
            return data;
        }

        function populateTable(tableBodyId, items = [], isFormData = false) {
            const tableBody = document.getElementById(tableBodyId);
            if (!tableBody) return;
            tableBody.innerHTML = '';
            const finalItems = (items && items.length > 0) ? items : [{}];
            
            finalItems.forEach(item => tableBody.appendChild(createRow(item, isFormData)));
        }

        function populateForm(data) {
            try {
                if (!data) {
                    populateTable('params-table-body', [], false);
                    populateTable('headers-table-body', [], false);
                    populateTable('form-data-table-body', [], true);
                    populateTable('url-encoded-table-body', [], false);
                    return;
                }

                const methodSelect = document.querySelector('.method-select');
                const urlInput = document.querySelector('.url-input');

                if (methodSelect && data.method) methodSelect.value = data.method; 
                if (urlInput && data.name) urlInput.value = data.name;

                if (data.authorization && data.authorization.type) {
                    const authSelect = document.getElementById('auth-select');
                    if (authSelect) {
                        authSelect.value = data.authorization.type;
                        authSelect.dispatchEvent(new Event('change')); 
                    }
                    if (data.authorization.type === 'basic-auth' && data.authorization.credentials) {
                        const inputs = document.querySelectorAll('#auth-content-basic-auth .auth-input');
                        if (inputs[0]) inputs[0].value = data.authorization.credentials.username || '';
                        if (inputs[1]) inputs[1].value = data.authorization.credentials.password || '';
                    } else if (data.authorization.type === 'bearer-token' && data.authorization.credentials) {
                        const tokenInput = document.querySelector('#auth-content-bearer-token .auth-input');
                        if (tokenInput) tokenInput.value = data.authorization.credentials.token || '';
                    }
                }
                
                populateTable('params-table-body', data.params || [], false);
                populateTable('headers-table-body', data.headers || [], false);

                if (data.body && data.body.mode) {
                    const radio = document.querySelector(`input[name="body-type"][value="${data.body.mode}"]`);
                    if (radio) radio.checked = true;
                    
                    document.querySelectorAll('.body-content').forEach(el => el.classList.remove('active'));
                    const target = document.getElementById('body-content-' + data.body.mode);
                    if (target) target.classList.add('active');

                    if (data.body.mode === 'form-data') populateTable('form-data-table-body', data.body.data || [], true);
                    if (data.body.mode === 'x-www-form-urlencoded') populateTable('url-encoded-table-body', data.body.data || [], false);
                    
                    if (data.body.mode === 'raw') {
                        const rawTA = document.querySelector('#body-content-raw .raw-textarea');
                        if (rawTA) rawTA.value = data.body.raw || '';
                        const rawLang = document.querySelector('#body-content-raw .raw-lang-selector');
                        if (rawLang && data.body.options && data.body.options.language) rawLang.value = data.body.options.language;
                    }
                    
                    if (data.body.mode === 'binary' && data.body.file && data.body.file.name) {
                        const fileNameDisplay = document.querySelector('#body-content-binary .file-name-display');
                        if (fileNameDisplay) fileNameDisplay.textContent = data.body.file.name;
                    }
                    
                    if (data.body.mode === 'graphql' && data.body.graphql) {
                        const t = document.querySelectorAll('#body-content-graphql .raw-textarea');
                        if (t[0]) t[0].value = data.body.graphql.query || '';
                        if (t[1]) t[1].value = data.body.graphql.variables || '';
                    }
                }

                if (data.scripts) {
                    const pre = document.querySelector('#script-pane-pre-request .raw-textarea');
                    const post = document.querySelector('#script-pane-post-response .raw-textarea');
                    if (pre) pre.value = data.scripts.pre_request || '';
                    if (post) post.value = data.scripts.post_response || '';
                }

            } catch (e) {
                console.error('populateForm error:', e);
            } 
        }

        function collectApiData() {
            const apiData = {
                name: document.querySelector('.url-input') ? document.querySelector('.url-input').value : '',
                method: document.querySelector('.method-select') ? document.querySelector('.method-select').value : 'GET',
                authorization: {},
                params: collectTableData('params-table-body'),
                headers: collectTableData('headers-table-body'),
                body: {},
                scripts: {}
            };

            const authTypeEl = document.getElementById('auth-select');
            const authType = authTypeEl ? authTypeEl.value : 'no-auth';
            apiData.authorization.type = authType;

            if (authType === 'basic-auth') {
                const inputs = document.querySelectorAll('#auth-content-basic-auth .auth-input');
                apiData.authorization.credentials = {
                    username: inputs[0] ? inputs[0].value : '',
                    password: inputs[1] ? inputs[1].value : ''
                };
            } else if (authType === 'bearer-token') {
                const tokenInput = document.querySelector('#auth-content-bearer-token .auth-input');
                apiData.authorization.credentials = { token: tokenInput ? tokenInput.value : '' };
            }

            const bodyType = document.querySelector('input[name="body-type"]:checked') ? document.querySelector('input[name="body-type"]:checked').value : 'none';
            apiData.body.mode = bodyType;

            if (bodyType === 'form-data') {
                apiData.body.data = collectTableData('form-data-table-body');
            }
            else if (bodyType === 'x-www-form-urlencoded') apiData.body.data = collectTableData('url-encoded-table-body');
            else if (bodyType === 'raw') {
                const rawTA = document.querySelector('#body-content-raw .raw-textarea');
                apiData.body.raw = rawTA ? rawTA.value : '';
                const rawLang = document.querySelector('#body-content-raw .raw-lang-selector');
                apiData.body.options = { language: rawLang ? rawLang.value : 'JSON' };
            } else if (bodyType === 'binary') {
                const fileInput = document.getElementById('binary-file-input');
                if (fileInput && fileInput.files && fileInput.files.length > 0) {
                    apiData.body.file = { name: fileInput.files[0].name }; 
                } else if (fileInput) {
                    const fileNameDisplay = document.querySelector('#body-content-binary .file-name-display');
                    if (fileNameDisplay && fileNameDisplay.textContent && fileNameDisplay.textContent !== 'No file selected') {
                        apiData.body.file = { name: fileNameDisplay.textContent };
                    }
                }
            } else if (bodyType === 'graphql') {
                const textareas = document.querySelectorAll('#body-content-graphql .raw-textarea');
                apiData.body.graphql = { query: textareas[0] ? textareas[0].value : '', variables: textareas[1] ? textareas[1].value : '' };
            }

            const pre = document.querySelector('#script-pane-pre-request .raw-textarea');
            const post = document.querySelector('#script-pane-post-response .raw-textarea');
            apiData.scripts.pre_request = pre ? pre.value : '';
            apiData.scripts.post_response = post ? post.value : '';

            return apiData;
        }


        document.addEventListener('DOMContentLoaded', function() {
            const initialData = @json($requestData ?? null); 
            
            try {
                populateForm(initialData);
            } catch (e) {
                console.warn('populateForm tidak bisa dijalankan:', e);
            }
        }); 

        (function initTabs() {
            const tabs = document.querySelectorAll('.tab-btn');
            if (!tabs) return;
            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    tabs.forEach(t => t.classList.remove('active'));
                    document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
                    tab.classList.add('active');
                    const tabId = tab.dataset.tab;
                    if (tabId) {
                        const pane = document.getElementById(tabId);
                        if (pane) pane.classList.add('active');
                    }
                });
            });
        })();

        (function initBodyType() {
            const radios = document.querySelectorAll('input[name="body-type"]');
            if (!radios) return;
            radios.forEach(radio => {
                radio.addEventListener('change', function() {
                    document.querySelectorAll('.body-content').forEach(content => content.classList.remove('active'));
                    const target = document.getElementById('body-content-' + this.value);
                    if (target) target.classList.add('active');
                });
            });
        })();

        (function initAuthSelect() {
            const authSelect = document.getElementById('auth-select');
            if (!authSelect) return;
            authSelect.addEventListener('change', function() {
                document.querySelectorAll('.auth-content').forEach(p => p.classList.remove('active'));
                const target = document.getElementById('auth-content-' + this.value);
                if (target) target.classList.add('active');
            });
        })();

        (function initScriptsNav() {
            const scriptNavBtns = document.querySelectorAll('.scripts-nav-btn');
            if (!scriptNavBtns) return;
            scriptNavBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    scriptNavBtns.forEach(b => b.classList.remove('active'));
                    document.querySelectorAll('.script-pane').forEach(p => p.classList.remove('active'));
                    this.classList.add('active');
                    const pane = document.getElementById('script-pane-' + this.dataset.scriptTab);
                    if (pane) pane.classList.add('active');
                });
            });
        })();

        (function initAddRowButtons() {
            const addParam = document.getElementById('add-param-row');
            if (addParam) addParam.addEventListener('click', () => {
                const tb = document.getElementById('params-table-body'); if (tb) tb.appendChild(createRow({}, false));
            });
            const addHeader = document.getElementById('add-header-row');
            if (addHeader) addHeader.addEventListener('click', () => {
                const tb = document.getElementById('headers-table-body'); if (tb) tb.appendChild(createRow({}, false));
            });
            const addFormData = document.getElementById('add-form-data-row');
            if (addFormData) addFormData.addEventListener('click', () => {
                const tb = document.getElementById('form-data-table-body'); if (tb) tb.appendChild(createRow({}, true));
            });
            const addUrlEncoded = document.getElementById('add-url-encoded-row');
            if (addUrlEncoded) addUrlEncoded.addEventListener('click', () => {
                const tb = document.getElementById('url-encoded-table-body'); if (tb) tb.appendChild(createRow({}, false));
            });
        })();

        (function initToggleAutoHeaders() {
            const btn = document.getElementById('toggle-auto-headers');
            if (!btn) return;
            btn.addEventListener('click', function() {
                const autoHeaderRows = document.querySelectorAll('#headers-table-body .auto-header-row');
                let isHidden = autoHeaderRows.length > 0 && autoHeaderRows[0].style.display === 'none';
                autoHeaderRows.forEach(row => { row.style.display = isHidden ? '' : 'none'; });
                this.textContent = isHidden ? 'Hide Auto-generated' : 'Show Auto-generated';
            });
        })();

        (function initBinaryFileInput() {
            const fileInput = document.getElementById('binary-file-input');
            if (!fileInput) return;
            fileInput.addEventListener('change', function(e) {
                const fileNameDisplay = this.parentElement.querySelector('.file-name-display');
                if (fileNameDisplay) fileNameDisplay.textContent = e.target.files.length > 0 ? e.target.files[0].name : 'No file selected';
            });
        })();

        (function initResizeHandle() {
            const handle = document.querySelector('.resize-handle');
            const requestPanel = document.querySelector('.request-panel');
            if (!handle || !requestPanel) return;
            let dragging = false;
            handle.addEventListener('mousedown', function(e) {
                dragging = true;
                document.body.style.userSelect = 'none';
            });
            document.addEventListener('mousemove', function(e) {
                if (!dragging) return;
                const top = requestPanel.offsetTop;
                const newHeight = e.clientY - top;
                if (newHeight > 120) requestPanel.style.height = `${newHeight}px`;
            });
            document.addEventListener('mouseup', function() {
                if (!dragging) return;
                dragging = false;
                document.body.style.userSelect = '';
            });
        })();

        const characterId = @json($character->id ?? null);
        const sendBtn = document.querySelector('.send-btn');
        const saveBtn = document.querySelector('.save-btn');
        const responsePanel = document.querySelector('.response-content');

        if (sendBtn) {
            sendBtn.addEventListener('click', async function(e) {
                e.preventDefault();
                
                let apiData;
                try {
                    apiData = collectApiData();
                } catch (e) {
                    console.error('collectApiData error', e);
                    alert('Gagal mengumpulkan data API: ' + e.message);
                    return;
                }

                const csrfMeta = document.querySelector('meta[name="csrf-token"]');
                const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : null;
                let requestUrl = apiData.name || ''; 

                const method = apiData.method || 'GET';
                let options = { method, headers: {} };

                const params = collectTableData('params-table-body');
                const enabledParams = params.filter(p => p.enabled && p.key);
                if (enabledParams.length > 0) {
                    const searchParams = new URLSearchParams(requestUrl.includes('?') ? requestUrl.substring(requestUrl.indexOf('?') + 1) : '');
                    enabledParams.forEach(p => searchParams.append(p.key, p.value));
                    const base = requestUrl.includes('?') ? requestUrl.substring(0, requestUrl.indexOf('?')) : requestUrl;
                    requestUrl = base + '?' + searchParams.toString();
                }

                const headerRows = collectTableData('headers-table-body');
                if (headerRows && headerRows.length > 0) {
                    headerRows.forEach(h => {
                        if (h.enabled && h.key) options.headers[h.key] = h.value;
                    });
                }
                
                let bodyToSend = null;
                if (method !== 'GET' && apiData.body) {
                    if (apiData.body.mode === 'raw' && apiData.body.raw) {
                        bodyToSend = apiData.body.raw;
                    } else if (apiData.body.mode === 'x-www-form-urlencoded') {
                        const params = new URLSearchParams();
                        (apiData.body.data || []).forEach(item => {
                            if (item.enabled && item.key) params.append(item.key, item.value);
                        });
                        bodyToSend = params.toString();
                        options.headers['Content-Type'] = 'application/x-www-form-urlencoded';
                    }
                }
                
                let proxyBody = null;
                if (bodyToSend) {
                    if (bodyToSend.toString() === '[object FormData]') {
                        proxyBody = JSON.stringify({ mode: 'form-data', data: apiData.body.data.filter(d => d.enabled && d.key) });
                    } else if (bodyToSend.toString() === '[object File]') {
                        const fileInput = document.getElementById('binary-file-input');
                        if (fileInput && fileInput.files.length > 0) {
                            const file = fileInput.files[0];
                            proxyBody = JSON.stringify({ mode: 'binary', file_name: file.name, file_size: file.size, file_type: file.type });
                        }
                    } else {
                        proxyBody = bodyToSend;
                    }
                }
                
                if (responsePanel) responsePanel.innerHTML = `<p style="color:#6b7280;padding:1rem;">⏳ Sending request to server...</p>`;
                
                try {
                    const res = await fetch(`{{ route('api.test') }}`, {
                        method: 'POST',
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json", 
                            "X-CSRF-TOKEN": csrfToken 
                        },
                        body: JSON.stringify({
                            character_id: characterId, 
                            request_data_full: apiData,
                            
                            url: requestUrl,
                            method: method,
                            headers: options.headers,
                            body: proxyBody,
                        })
                    });
                    
                    const rawText = await res.text();
                    let parsedBody;
                    try { parsedBody = JSON.parse(rawText); } catch { parsedBody = rawText; }
                    const headersObj = {};
                    res.headers.forEach((val, key) => headersObj[key] = val);

                    const formatted = typeof parsedBody === 'object' ? JSON.stringify(parsedBody, null, 2) : String(parsedBody);
                    let color = res.ok ? '#16a34a' : '#dc2626';
                    if (res.status >= 300 && res.status < 400) color = '#f59e0b';
                    if (res.status >= 500) color = '#7f1d1d';

                    if (responsePanel) {
                        responsePanel.innerHTML = `
                            <div style="padding: .75rem 1rem;">
                                <div style="margin-bottom:.5rem;">
                                    <strong>Status:</strong>
                                    <span style="color:${color};"> ${res.status} ${escapeHtml(res.statusText)}</span>
                                </div>
                                <div style="margin-bottom:.5rem;">
                                    <strong>Headers:</strong>
                                    <pre class="response-output" style="white-space:pre-wrap;">${escapeHtml(JSON.stringify(headersObj, null, 2))}</pre>
                                </div>
                                <div>
                                    <strong>Body:</strong>
                                    <pre class="response-output" style="white-space:pre-wrap;">${escapeHtml(formatted)}</pre>
                                </div>
                            </div>
                        `;
                    }
                } catch (err) {
                    console.error('Fetch error:', err);
                    if (responsePanel) {
                        responsePanel.innerHTML = `<div class="response-status error">⚠️ Error: ${escapeHtml(err.message)}</div>`;
                    }
                }
            });
        } else {
            console.warn('Tombol .send-btn tidak ditemukan — binding send disabled.');
        }

        if (saveBtn) {
            saveBtn.addEventListener('click', async function(e) {
            e.preventDefault();
            
            let apiData;
            try {
                apiData = collectApiData();
            } catch (e) {
                console.error('collectApiData error', e);
                alert('Gagal mengumpulkan data API: ' + e.message);
                return;
            }

            const jsonData = JSON.stringify(apiData); 
            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : null;
            let requestUrl = apiData.name || ''; 

            let fileName = (requestUrl || '').trim().toLowerCase() 
                                        .replace(/[^a-z0-9\s-]/g, '')
                                        .replace(/\s+/g, '-');
            
            try {
                const saveRes = await fetch(`{{ route('file.saveAsJson') }}`, {
                    method: 'POST',
                    headers: getJsonHeaders(csrfToken),
                    body: JSON.stringify({ 
                        filename: fileName, 
                        json_data: jsonData, 
                        character_id: characterId,
                        url: requestUrl 
                    }) 
                });

                const saveData = await saveRes.json();
                if (saveData.status !== 'success') {
                    alert('Gagal menyimpan request: ' + (saveData.message || 'Error tidak diketahui.'));
                } else {
                    console.log('Request saved successfully:', saveData);
                    alert('Request berhasil disimpan!');
                }
            } catch (err) {
                console.error('Error saving JSON file:', err);
                alert('Terjadi kesalahan saat menyimpan file: ' + err.message);
            }
        });
    }

</script>
@endsection
<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Dokumentasi API')</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">
    @stack('meta')
    
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            font-size: 13px;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            color: #212529;
            -webkit-font-smoothing: antialiased;
        }

        input, select, textarea, button {
            font-family: inherit;
            font-size: inherit;
        }

        h1, h2 {
            text-align: left;
            color: #767676;
            font-size: 16px;
        }

        form {
            margin-bottom: 15px;
            padding: 8px;
            background: white;
            border-radius: 4px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.05);
            display: flex;
            gap: 5px;
            border: 1px solid #ddd;
        }

        form input[type="text"] {
            flex: 1;
            padding: 5px 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            outline: none;
        }

        ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        /* Gaya untuk list di halaman utama (index.blade.php) */
        li {
            background: white;
            padding: 8px 12px;
            margin-bottom: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }

        .btn {
            padding: 6px 12px;
            border-radius: 4px;
            border: 1px solid #ccc;
            margin-bottom: 10px;
            cursor: pointer;
            font-weight: 500;
            transition: background-color 0.2s;
            background-color: #f8f9fa;
            text-decoration: none;
            display: inline-block;
            color: #333;
        }
        .btn:hover { background-color: #e9ecef; }
        
        .btn-green { background-color: #28a745; color: white; border-color: #28a745;}
        .btn-green:hover { background-color: #218838; }
        .btn-yellow { background-color: #ffc107; color: #333; border-color: #ffc107;}
        .btn-yellow:hover { background-color: #e0a800; }
        .btn-red { background-color: #dc3545; color: white; border-color: #dc3545;}
        .btn-red:hover { background-color: #c82333; }
        .btn-group { display: flex; gap: 5px; }

        .success, .error {
            margin: 10px 0;
            padding: 10px;
            border-radius: 4px;
        }
        .error { background-color: #ffe6e6; color: #d9534f; }
        .success { background-color: #e6ffed; color: #28a745; }
        .error ul { list-style: disc; padding-left: 20px; }
        .error li { background: none; box-shadow: none; padding: 2px 0; }

        .back-link {
            display: inline-block;
            margin-top: 10px;
            text-decoration: none;
            color: #007bff;
        }

        /* === BAGIAN 2: LAYOUT UTAMA (SIDEBAR & KONTEN) === */
        .content {
            margin-left: 180px; 
            padding: 15px;
        }
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: 160px;
            background-color: #2E1F5E;
            padding: 10px 0;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 10px;
            font-size: 16px;
            color: #ffffff; 
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar ul li {
            background: white;
            box-shadow: 0px 1px 2px rgba(0,0,0,0.05);
            margin-bottom: 2px;
        }

        .sidebar ul li a {
            text-decoration: none;
            color: #000;
            font-size: 12px;
            font-weight: 500;
            transition: 0.2s;
            display: block;
            border-radius: 4px;
            text-align: center;
            padding: 6px;
        }

        .sidebar ul li a:hover {
            background-color: #d3ccea;
        }

        .menu-inline {
            display: flex;
            justify-content: space-between;
            gap: 4px;
            padding: 8px;
        }

        .menu-inline a {
            flex: 1;
            background: #f8f9fa;
            border: 1px solid #ddd;
        }

        .postman-container {
            display: flex;
            flex-direction: column;
            height: calc(100vh - 30px);
            overflow: hidden;
        }

        .request-panel {
            display: flex;
            flex-direction: column;
            min-height: 250px;
        }

        .response-panel {
        display: flex;
        flex-direction: column;
        flex-grow: 1;
        min-height: 100px; 
        max-height: 300px; 
        border-top: 1px solid #e5e7eb;
        overflow: hidden;
        }

        .response-header {
        padding: 0.75rem 1rem;
        background-color: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
        font-weight: 600;
        color: #374151;
        }

        .response-content {
        background-color: #ffffff;
        overflow-y: auto;
        padding: 1rem;
        font-family: 'Inter', 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        font-size: 14px;
        line-height: 1.5;
        color: #111827;
        }

        .response-output {
        background: #f3f4f6;
        border-radius: 6px;
        padding: 1rem;
        overflow-x: auto;
        font-family: monospace;
        font-size: 13px;
        white-space: pre-wrap;
        word-break: break-word;
        color: #1f2937;
        max-height: 400px; 
        overflow-y: auto;
        resize: none;
        }

        .response-status {
        margin-top: 10px;
        font-weight: 600;
        font-size: 13px;
        padding: 0.5rem;
        border-radius: 4px;
        width: fit-content;
        }

        .response-status.success {
        color: #065f46;
        background-color: #d1fae5;
        }

        .response-status.error {
        color: #991b1b;
        background-color: #fee2e2;
        }

        .empty-response-placeholder {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        height: 100%;
        color: #9ca3af;
        }
        .empty-response-placeholder p {
        margin-top: 10px;
        }


        .resize-handle {
            height: 8px;
            background-color: #f3f4f6;
            cursor: ns-resize;
            border-top: 1px solid #e5e7eb;
            border-bottom: 1px solid #e5e7eb;
        }

        .url-box {
            display: flex;
            align-items: center;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: white;
            padding: 5px;
            margin-bottom: 10px;
        }

        .method-select {
            border: none;
            background-color: transparent;
            font-weight: bold;
            color: #28a745;
            padding: 4px 8px;
            cursor: pointer;
        }
        
        .url-input-wrapper { flex-grow: 1; }
        .url-input {
            border: none;
            background-color: transparent;
            width: 100%;
            padding: 5px;
            outline: none;
        }

        .send-btn {
            background-color: #0d6efd;
            color: white;
            border: none;
            padding: 6px 16px;
            font-weight: 500;
            border-radius: 4px;
            cursor: pointer;
        }

        .tabs { display: flex; gap: 4px; }
        .tab-btn {
            padding: 6px 12px;
            background: transparent;
            border: none;
            border-bottom: 2px solid transparent;
            border-radius: 4px 4px 0 0;
            cursor: pointer;
            font-weight: 500;
            color: #6c757d;
        }
        .tab-btn.active {
            color: #0d6efd;
            border-bottom: 2px solid #0d6efd;
        }

        .tab-content {
            flex-grow: 1;
            overflow-y: auto;
            padding: 15px;
            border-top: 1px solid #e5e7eb;
        }

        .tab-pane { display: none; }
        .tab-pane.active { display: block; }
        
        .radio-options { display: flex; gap: 20px; margin-bottom: 15px; }
        .radio-options label { display: flex; align-items: center; gap: 5px; cursor: pointer; }
        
        .body-content { display: none; min-height: 200px; }
        .body-content.active { display: block; }
        .body-content-message { text-align: center; padding: 50px 0; color: #888; }
        
        .raw-controls { display: flex; justify-content: flex-end; margin-bottom: 5px; }
        .raw-textarea {
            width: 100%;
            min-height: 150px;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            resize: vertical;
        }

        .table-container { border: 1px solid #ddd; border-radius: 4px; overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        table th, table td {
            padding: 6px 8px;
            text-align: left;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }
        table th {
            background-color: #f8f9fa;
            font-size: 11px;
            text-transform: uppercase;
            color: #6c757d;
            font-weight: 500;
        }
        table tr:last-child td { border-bottom: none; }
        table input[type="text"] {
            width: 100%;
            border: none;
            background: transparent;
            padding: 4px 0;
            outline: none;
        }

        table th:first-child, table td:first-child,
        table th:last-child, table td:last-child {
            width: 5%;
            text-align: center;
        }
        
        .delete-row-btn {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 18px;
            line-height: 1;
            color: #dc3545;
            visibility: hidden;
        }

        .scripts-container {
            display: flex; 
            border: 1px solid #ddd;
            border-radius: 4px;
            height: 250px;
        }
        .scripts-nav {
            flex-basis: 160px; 
            flex-shrink: 0;
            border-right: 1px solid #ddd;
            background-color: #f8f9fa;
        }
        .scripts-content {
            flex-grow: 1;
        }
        .scripts-nav-btn {
            display: block;
            width: 100%;
            padding: 10px;
            border: none;
            border-bottom: 1px solid #ddd;
            background-color: transparent;
            text-align: left;
            cursor: pointer;
        }
        .scripts-nav-btn.active {
            background-color: #fff;
            font-weight: bold;
        }
        .script-pane {
            display: none;
            height: 100%;
        }
        .script-pane.active {
            display: block;
        }
        .script-pane .raw-textarea {
            height: 100%;
            border: none;
            box-sizing: border-box; /* Penting! */
        }

        tr:hover .delete-row-btn { visibility: visible; }
        
        .form-data-value-cell { min-height: 38px; display: flex; align-items: center; gap: 8px; }
        .form-data-value-cell select { border: none; background: transparent; cursor: pointer; }
        .file-selector-btn { color: #007bff; cursor: pointer; }
        .file-input-wrapper { display: flex; align-items: center; gap: 10px; }
        .file-name-display { font-style: italic; color: #555; }

        .auth-type-section { display: flex; align-items: center; gap: 10px; margin-bottom: 20px; }
        .auth-row { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; }
        .auth-row label { flex-basis: 100px; flex-shrink: 0; }
        .auth-input { flex-grow: 1; padding: 5px; border: 1px solid #ccc; border-radius: 4px; }
        .auth-content { display: none; }
        .auth-content.active { display: block; }
        
        .graphql-container { display: flex; height: 250px; gap: 10px; }
        .graphql-container > div { flex: 1; display: flex; flex-direction: column; }
        .graphql-container h4 { margin-top: 0; margin-bottom: 5px; font-size: 12px; }
        .graphql-container textarea { height: 100%; }

        #add-param-row, #add-header-row,
        #add-form-data-row, #add-url-encoded-row {
            margin-top: 10px;
        }
    
    </style>
</head>
<body>
    @include('partial.admin.navbar')

    <div class="content">
        @yield('content')
    </div>
</body>
</html>
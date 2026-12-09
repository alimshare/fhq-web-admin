@extends('layouts.materialized')

@section('content')

        <!--breadcrumbs start-->
        <div id="breadcrumbs-wrapper">
          <div class="container">
            <div class="row">
              <div class="col s12">
                <h5 class="breadcrumbs-title">Add Setting</h5>
                <ol class="breadcrumbs">
                    <li><a href="/" class="cyan-text">Dashboard</a></li>
                    <li><a href="{{ route('settings.index') }}">Settings</a></li>
                    <li class="active">Add</li>
                </ol>
              </div>
            </div>
          </div>
        </div>
        <!--breadcrumbs end-->
        

        <!--start container-->
        <div class="container" style="margin-bottom: 25px">
            <div class="section">
                <div class="row">
                    <div class="col s12">
                        <div class="card">
                            <div class="card-content">
                                <span class="card-title">Create New Setting</span>
                                <form action="{{ route('settings.store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="input-field">
                                        <input id="key" type="text" name="key" required>
                                        <label for="key">Key</label>
                                    </div>
                                    <div class="input-field">
                                        <select id="setting-type" name="type" required>
                                            <option value="string" {{ old('type', 'string') === 'string' ? 'selected' : '' }}>String</option>
                                            <option value="int" {{ old('type') === 'int' ? 'selected' : '' }}>Integer</option>
                                            <option value="bool" {{ old('type') === 'bool' ? 'selected' : '' }}>Boolean</option>
                                            <option value="json" {{ old('type') === 'json' ? 'selected' : '' }}>JSON</option>
                                            <option value="image" {{ old('type') === 'image' ? 'selected' : '' }}>Image</option>
                                            <option value="file" {{ old('type') === 'file' ? 'selected' : '' }}>File (.docx)</option>
                                        </select>
                                        <label>Type</label>
                                    </div>
                                    <div id="text-value-field" class="input-field">
                                        <textarea id="value" name="value" class="materialize-textarea">{{ old('value') }}</textarea>
                                        <label for="value">Value</label>
                                    </div>
                                    <div id="image-value-field" class="file-field input-field" style="display: none">
                                        <div class="btn">
                                            <span>Upload image</span>
                                            <input type="file" name="image" accept="image/*">
                                        </div>
                                        <div class="file-path-wrapper">
                                            <input class="file-path validate" type="text" placeholder="Choose an image">
                                        </div>
                                    </div>
                                    <div id="file-value-field" class="file-field input-field" style="display: none">
                                        <div class="btn">
                                            <span>Upload file</span>
                                            <input type="file" name="file" accept=".docx">
                                        </div>
                                        <div class="file-path-wrapper">
                                            <input class="file-path validate" type="text" placeholder="Choose a .docx file">
                                        </div>
                                    </div>
                                    @error('file')
                                        <span class="red-text">{{ $message }}</span>
                                    @enderror
                                    @error('image')
                                        <span class="red-text">{{ $message }}</span>
                                    @enderror
                                    <div class="input-field">
                                        <input id="group" type="text" name="group">
                                        <label for="group">Group</label>
                                    </div>
                                    <div class="input-field">
                                        <textarea id="description" name="description" class="materialize-textarea"></textarea>
                                        <label for="description">Description</label>
                                    </div>
                                    <button type="submit" class="btn waves-effect waves-light">Save</button>
                                    <a href="{{ route('settings.index') }}" class="btn waves-effect waves-light grey">Cancel</a>
                                </form>
                                <script>
                                    var settingType = document.getElementById('setting-type');
                                    var textValueField = document.getElementById('text-value-field');
                                    var imageValueField = document.getElementById('image-value-field');
                                    var fileValueField = document.getElementById('file-value-field');

                                    function toggleSettingValueField() {
                                        var isImage = settingType.value === 'image';
                                        var isFile = settingType.value === 'file';
                                        textValueField.style.display = (isImage || isFile) ? 'none' : '';
                                        imageValueField.style.display = isImage ? '' : 'none';
                                        fileValueField.style.display = isFile ? '' : 'none';
                                    }

                                    settingType.addEventListener('change', toggleSettingValueField);
                                    toggleSettingValueField();
                                </script>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

@endsection
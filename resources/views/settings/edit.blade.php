@extends('layouts.materialized')

@section('content')

        <!--breadcrumbs start-->
        <div id="breadcrumbs-wrapper">
          <div class="container">
            <div class="row">
              <div class="col s12">
                <h5 class="breadcrumbs-title">Edit Setting</h5>
                <ol class="breadcrumbs">
                    <li><a href="/" class="cyan-text">Dashboard</a></li>
                    <li><a href="{{ route('settings.index') }}">Settings</a></li>
                    <li class="active">Edit</li>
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
                                <span class="card-title">Edit Setting</span>
                                <form action="{{ route('settings.update', $setting) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="input-field">
                                        <input id="key" type="text" name="key" value="{{ $setting->key }}" required>
                                        <label for="key">Key</label>
                                    </div>
                                    <div class="input-field">
                                        <textarea id="value" name="value" class="materialize-textarea">{{ $setting->value }}</textarea>
                                        <label for="value">Value</label>
                                    </div>
                                    <div id="image-upload-field" class="file-field input-field" @if($setting->type !== 'image') style="display: none" @endif>
                                        <div class="btn">
                                            <span>Upload image</span>
                                            <input type="file" name="image" accept="image/*">
                                        </div>
                                        <div class="file-path-wrapper">
                                            <input class="file-path validate" type="text" placeholder="Choose an image">
                                        </div>
                                    </div>
                                    <div id="file-upload-field" @if($setting->type !== 'file') style="display: none" @endif>
                                        <div class="file-field input-field">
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
                                        @if($setting->type === 'file' && $setting->value)
                                            <p>
                                                File saat ini: <a href="{{ route('settings.download', $setting) }}">unduh</a>
                                            </p>
                                            <p>
                                                <label><input type="checkbox" name="remove_file" value="1"><span>Hapus file (kembali ke default bawaan)</span></label>
                                            </p>
                                        @endif
                                    </div>
                                    @error('image')
                                        <span class="red-text">{{ $message }}</span>
                                    @enderror
                                    @if($setting->type === 'image' && $setting->value)
                                    <div style="margin-bottom: 20px">
                                        <img src="{{ $setting->value }}" alt="Current application logo" style="max-width: 240px; max-height: 100px">
                                    </div>
                                    @endif
                                    <div class="input-field">
                                        <select name="type" required>
                                            <option value="string" {{ $setting->type == 'string' ? 'selected' : '' }}>String</option>
                                            <option value="int" {{ $setting->type == 'int' ? 'selected' : '' }}>Integer</option>
                                            <option value="bool" {{ $setting->type == 'bool' ? 'selected' : '' }}>Boolean</option>
                                            <option value="json" {{ $setting->type == 'json' ? 'selected' : '' }}>JSON</option>
                                            <option value="image" {{ $setting->type == 'image' ? 'selected' : '' }}>Image</option>
                                            <option value="file" {{ $setting->type == 'file' ? 'selected' : '' }}>File (.docx)</option>
                                        </select>
                                        <label>Type</label>
                                    </div>
                                    <div class="input-field">
                                        <input id="group" type="text" name="group" value="{{ $setting->group }}">
                                        <label for="group">Group</label>
                                    </div>
                                    <div class="input-field">
                                        <textarea id="description" name="description" class="materialize-textarea">{{ $setting->description }}</textarea>
                                        <label for="description">Description</label>
                                    </div>
                                    <button type="submit" class="btn waves-effect waves-light">Update</button>
                                    <a href="{{ route('settings.index') }}" class="btn waves-effect waves-light grey">Cancel</a>
                                </form>
                                <script>
                                    document.addEventListener('DOMContentLoaded', function () {
                                        var settingType = document.querySelector('select[name="type"]');
                                        var imageUploadField = document.getElementById('image-upload-field');
                                        var fileUploadField = document.getElementById('file-upload-field');

                                        if (settingType && imageUploadField) {
                                            settingType.addEventListener('change', function () {
                                                imageUploadField.style.display = settingType.value === 'image' ? '' : 'none';
                                                fileUploadField.style.display = settingType.value === 'file' ? '' : 'none';
                                            });
                                        }
                                    });
                                </script>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

@endsection
<div class="{{ $viewClass['form-group'] }} {!! !$errors->has($errorKey) ? '' : 'has-error' !!}">

  <label for="{{ $id }}" class="{{ $viewClass['label'] }} control-label">{{ $label }}</label>

  <div class="{{ $viewClass['field'] }}">

    @include('admin::form.error')

    <div class="wangeditor-wrapper" style="border:1px solid #cccccc; z-index:9999;">
      <div id="{{$id}}-toolbar" style="border-bottom:1px solid #cccccc;"><!-- 工具栏 --></div>
      <div id="{{$id}}-content" style="min-height:340px;"><!-- 编辑器内容--></div>
    </div>

    <input id="input-{{ $id }}" type="hidden" name="{{ $name }}" value="{{ old($column, $value) }}" />

    @include('admin::form.help-block')

  </div>
</div>

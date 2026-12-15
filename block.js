/* Editor script for the "Biorhythm calculator" block. No build step: uses the wp.* globals. */
(function (wp) {
  var el = wp.element.createElement;
  var __ = wp.i18n.__;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var SelectControl = wp.components.SelectControl;
  var RangeControl = wp.components.RangeControl;
  var Disabled = wp.components.Disabled;
  var ServerSideRender = wp.serverSideRender;

  wp.blocks.registerBlockType('biorhythm-com/calculator', {
    title: __('Biorhythm calculator', 'biorhythm-com-calculator'),
    description: __('Biorhythm calculator by biorhythm.com', 'biorhythm-com-calculator'),
    edit: function (props) {
      var a = props.attributes;
      return el(
        'div',
        useBlockProps(),
        el(
          InspectorControls,
          null,
          el(
            PanelBody,
            { title: __('Settings', 'biorhythm-com-calculator') },
            el(SelectControl, {
              label: __('Language', 'biorhythm-com-calculator'),
              value: a.lang,
              options: [
                { value: '', label: __('Plugin setting', 'biorhythm-com-calculator') },
                { value: 'auto', label: __('Site language (automatic)', 'biorhythm-com-calculator') },
                { value: 'en', label: 'English' },
                { value: 'de', label: 'Deutsch' },
                { value: 'it', label: 'Italiano' },
                { value: 'es', label: 'Español' },
              ],
              onChange: function (v) { props.setAttributes({ lang: v }); },
            }),
            el(RangeControl, {
              label: __('Height in pixels (0 = default)', 'biorhythm-com-calculator'),
              value: a.height,
              min: 0,
              max: 900,
              step: 10,
              onChange: function (v) { props.setAttributes({ height: v || 0 }); },
            })
          )
        ),
        el(Disabled, null, el(ServerSideRender, { block: 'biorhythm-com/calculator', attributes: a }))
      );
    },
    save: function () { return null; },
  });
})(window.wp);

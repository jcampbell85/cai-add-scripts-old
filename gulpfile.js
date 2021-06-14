const {src, dest} = require('gulp');
const zip = require('gulp-zip');

exports.default = function(){
  return src('cai-add-scripts')
    .pipe(zip('cai-add-scripts.zip'))
    .pipe(dest('dist'))
}
const {src, dest} = require('gulp');
const zip = require('gulp-zip');

exports.default = function(){
  return src('dev/**/*')
    .pipe(zip('cai-add-scripts.zip'))
    .pipe(dest('dist'))
}
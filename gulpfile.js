const { schedulingPolicy } = require('cluster');
var gulp = require('gulp');
var zip = require('gulp-zip');

gulp.task('dist-zip', function(){
  var source = 'dev';
  var destination = 'dist';
  return gulp.src([
    source + '/**/*'
  ])
  .pipe(zip('cai-add-scripts.zip'))
  .pipe(gulp.dest(destination))
});

gulp.task('default', 'dist-zip');
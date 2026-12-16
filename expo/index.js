var mysql      = require('mysql'),
    db = mysql.createConnection({
      host     : 'localhost',
      user     : 'razvezani',
      password : '8Jaur4576f',
      database : 'ddr_razvezanijezik'
    }),
    slug = require('slug'),
    dict = {},
    riot = require('riot'),
    template = require('./xml.tag'),
    raw = require('./raw.tag'),
    he = require('he');

    function clean(str) {
      var lnk = 0;
      str = str
        .replace(/&/g,'&amp;')
        .replace(/</g,'&lt;')
        .replace(/>/g,'&gt;')
//      .replace(/\(\((.*?)\)\)/g,'<ref target="#$1">$1</ref>') //should have slug!
        .replace(/\[http([^ ]*?)\]/g,function (matches,x) {
          return '<ref target="http' + x + '">[' + (++lnk) + ']</ref>'
        })
        .replace(/\[http([^ ]*?)\s+?(.*?)\]/g,'<ref target="http$1">$2</ref>')
        .replace(/(\s|,|^)\*\*(.*?)\*\*(\s|,|;|\.|$)/g,'$1<hi rend="bold">$2</hi>$3')
        .replace(/(\s|,|^)\/\/(.*?)\/\/(\s|,|;|\.|$)/g,'$1<hi rend="italic">$2</hi>$3')
        .replace(/\n\n/g,'##EOL##')
        .replace(/\n/g,'<lb/>')
        .replace(/##EOL##/g,'</p>\n<p>')
      return '<p>' + str + '</p>'
    }

db.connect();

db.query("select convert(binary title using utf8) as head,version,mutable,length,time as datum,convert(binary body using utf8) as content,convert(binary keywords using utf8) as tags from pages order by 1,2 desc", function (error, results, fields) {
  if (error) throw error;


  results.forEach(function(r) {
    var id = slug(r.head.replace('/pripomni','').toLowerCase()),
        kind = r.head.match(/\/pripomni/) ? 'notes' : 'revisions';
    if (!dict[id]) {
    // open new entry
      r.tags = (r.tags.replace(/</g,'&lt;') || '').split(',');
      dict[id] = {
        id: 'rj.' + id,
        head: r.head.replace(/</g,'&lt;'),
        tags: r.tags,
        active: r.mutable=='on' && r.length>10 && r.tags.indexOf('PosebnaStran')==-1,
        revisions: [],
        notes: []
      }
    }
    //fill revision or note data
    dict[id][kind].push({
      version: r.version,
      datum: r.datum.toISOString(),
      content: clean(r.content),
    })

  });
  db.end();

/*
  var xml = riot.render(template,{data:{asrkc:dict['askrc']}});
  console.log(xml);

  process.exit();
*/

  var xml = [];
  xml.push('<body>');
  Object.keys(dict).forEach(function(k) {
    var entry = dict[k];
    if (!entry.active) return;
    xml.push('<entry xml:id="'+ entry.id +'">');
    xml.push('\t<head>'+ entry.head.trim() +'</head>');
    xml.push('\t<list type="keywords">');
    entry.tags.forEach(function(tag) {
      xml.push('\t\t<item>'+ tag.trim() +'</item>');
    });
    xml.push('\t</list>');
    entry.revisions.forEach(function(rev) {
      xml.push('\t\t<revision n="'+ rev.version +'">');
      xml.push('\t\t\t<dateline>');
      xml.push('\t\t\t\t<date>' + rev.datum + '</date>');
      xml.push('\t\t\t</dateline>');
      xml.push(rev.content);
      xml.push('\t\t</revision>');
    });
    entry.comments && entry.comments.forEach(function(rev) {
      xml.push('\t\t<comment n="'+ rev.version +'">');
      xml.push('\t\t\t<dateline>');
      xml.push('\t\t\t\t<date>' + rev.datum + '</date>');
      xml.push('\t\t\t</dateline>');
      xml.push(rev.content);
      xml.push('\t\t</comment>');
    });
    xml.push('</entry>');
  });
  xml.push('</body>');


  console.log(xml.join('\n'));

  process.exit();
});



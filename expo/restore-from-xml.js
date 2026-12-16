var mysql      = require('mysql'),
    db = mysql.createConnection({
      host     : 'localhost',
      user     : 'razvezani',
      password : '8Jaur4576f',
      database : 'ddr_razvezanijezik'
    }),
    fs = require('fs'),
    flow = require('xml-flow')

  var xmlStream = fs.createReadStream('rj.xml'),
      flowStream = flow(xmlStream)

  db.connect();

  flowStream.on('tag:entry',function(entry) {
    var head = entry.head,
        revisions = entry.revision.dateline ? [entry.revision] : entry.revision,
        first = true

    console.log('entry',head,revisions.length)
    revisions.forEach( function(r) {
      var mutable = first ? 'on' : 'off'
      first = false
      //console.log(head,muted,r.$attrs.n,r.dateline)
      db.query(
        "update pages_backup set mutable=?,time=? where convert(binary title using utf8) like ? and version=?",
        [mutable,r.dateline,'%'+head+'%',r.$attrs.n],
        function(e,res) { if (e) {throw e} else {console.log(head,r.$attrs.n)} })
    })
  })

  //xmlStream.pipe(parser)


/*

db.query("select convert(binary title using utf8) as head,version,mutable,length,time as datum,convert(binary body using utf8) as content,convert(binary keywords using utf8) as tags from pages_backup where convert(binary title using utf8) like '%žvižgovc%'", function (error, results, fields) {
  if (error) throw error;

console.log('results',results)
  db.end();

*/



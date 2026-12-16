<body>
    <entry each={ entry, eid in entries } if={ entry.active } no-reorder key=id xml:id="{ eid }">
        <head>{ entry.head.trim() }</head>
        <list type="keywords">
            <item each={ tag in entry.tags }>{ tag.trim() }</item>
        </list>
        <revision each={ revision in entry.revisions } no-reorder key="version" n="{ revision.version }">
            <dateline>
                <date>{ revision.datum }</date>
            </dateline>
            <content data-is="raw" data={revision}>
            </content>
        </revision>
        <comment each={ note in notes } no-reorder key="version" n="{ note.version }">
            <dateline>
                <date>{ note.datum }</date>
            </dateline>
            <content>
              { note.content }
            </content>
        </comment>
    </entry>

    <script>
      var tag = this;
      tag.entries = opts.data;
    </script>
</body>


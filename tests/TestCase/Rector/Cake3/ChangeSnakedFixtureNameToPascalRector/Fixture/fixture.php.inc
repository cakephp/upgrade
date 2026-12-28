<?php

namespace Cake\Upgrade\Test\TestCase\Rector\Cake3\ChangeSnakedFixtureNameToPascalRector\Fixture;

class Fixture
{
    protected $fixtures = [
        'app.users',
        'other_app.tags',
        'plugin.posts',
        'plugin.messages/deleted_messages',
        'app.Messages',
        'plugin.Data.Languages',
    ];
}

?>
-----
<?php

namespace Cake\Upgrade\Test\TestCase\Rector\Cake3\ChangeSnakedFixtureNameToPascalRector\Fixture;

class Fixture
{
    protected $fixtures = [
        'app.Users',
        'other_app.Tags',
        'plugin.Posts',
        'plugin.Messages/DeletedMessages',
        'app.Messages',
        'plugin.Data.Languages',
    ];
}

?>

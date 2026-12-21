# Follow one sign-in

Open [routes/accounts.php](../routes/accounts.php) and find `login()`. Suppose you entered `user1@example.invalid`. Follow that email through the project.

```text
Browser submits POST /login
  public/index.php creates the store and opens the route
    routes/accounts.php calls login()
      User::byLogin($login)
        records('users')
          $store->all('users')
            storage/local/site.json if it contains users
            storage/data/users.json otherwise
      password_verify checks the password against the stored hash
      signIn saves the ID in the session and redirects
Browser requests /dashboard for this sample account
  currentUser() looks up the ID again
  views/pages/dashboard.php prints the name
```

## Why make an object?

In [public/index.php](../public/index.php), find this line.

```php
$store = new JsonStore($writing);
```

[JsonStore](../app/JsonStore.php) is a class. It describes how to handle files. The word `new` creates one working copy of that class, called an object. PHP runs its `__construct` method immediately. The object keeps the data it reads for this request.

When the request can change a file, the constructor takes a lock before reading. Imagine two people sending messages at almost the same moment. If both read 10 messages and each saves 11, one message disappears. With the lock, the second writer waits, reads 11 and saves 12. Git branches only affect source files. Both browser windows still use the same running project.

Open [app/records.php](../app/records.php). The function `records('users')` calls `$store->all('users')`. The arrow calls a method on this particular object. Inside that method, `$this` means the same object. A private property like `$data` can only be accessed directly inside the class.

Now compare `User::byLogin($login)` in [app/User.php](../app/User.php). The double colon calls a static method on the class itself. You can look up someone before you know who they are. The result is an array with their details, or `null` if nobody matches.

## Where does a change go?

Look at [routes/chat.php](../routes/chat.php). The handler checks who can send the message, adds it to the conversation and runs this line.

```php
saveRecords(['conversations'=>$threads]);
```

This replaces the whole local conversations list. Other lists, such as users, keep their values. PHP writes a temporary file, then renames it when the write succeeds. A new request sees the saved list, even after logout.

The session remembers who signed in. A user has an `id` like U1. A favourite points to that same person with `user_id`. Editing the original examples won't change a list you already saved locally. Keep local files private, including password hashes.

## Try it

Open a normal window and a private window on the same server. Sign in as user1 and user7 using the [sample emails](../README.md). Open conversation C1 in both windows. Send a message from user1 and refresh user7. Find your message in the conversations list in `storage/local/site.json`.

1. If you remove the call to `saveRecords` from the send handler, what will user7 see after refreshing?
2. If you edit the example name in `storage/data/users.json` after registering a new user, which name will the dashboard show?
3. If user1 signs out, what happens to the message and the session ID stored for that user?

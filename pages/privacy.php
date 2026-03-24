<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
     * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    height: 100vh;
    background: url("/Consultlink/images/bg.jpg") no-repeat center center/cover;
    position: relative;
    color: #fff;
}
.overlay {
    position: absolute;
    inset: 0;
    background: rgba(10, 45, 90, 0.75);
    z-index: 1;
}
.container {
    position: relative;
    z-index: 2;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 20px;
}
</style>
<body>
    <div class="overlay"></div>
     <div class="container">
</body>
</html>
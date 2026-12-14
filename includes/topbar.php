<div class="topbar">

    <div>

        <h4 style="margin:0;color:#B71C1C;">

            Welcome,

            <strong>

                <?php echo $_SESSION['fname']." ".$_SESSION['lname']; ?>

            </strong>

        </h4>

        <p style="margin:0;color:#666;">

            Sual Tourism Information Management System

        </p>

    </div>

    <div>

        <span class="badge px-3 py-2" style="background:#B71C1C;font-size:14px;">

            <?php echo $_SESSION['role']; ?>

        </span>

    </div>

</div>
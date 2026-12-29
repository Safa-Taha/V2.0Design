# ROS 2 (Jazzy) Setup on Windows 10/11 via WSL 2

This guide walks through setting up **ROS 2 Jazzy Jalisco** on **Ubuntu 24.04 LTS** using **WSL 2**.

---

## 1. Prerequisites & WSL 2 Setup

WSL 2 comes with built-in GUI support (**WSLg**), so external X-servers (like VcXsrv) are no longer required for graphical apps like **Rviz2** or **Gazebo**.

### Check WSL Version
Open **Command Prompt (cmd)** or **PowerShell** on Windows and run:

```cmd
wsl -l -v
```

Ensure your distribution is running WSL 2:
```cmd
NAME      STATE           VERSION
* Ubuntu    Stopped         2
```

If your distribution is still using Version 1, update it via Command Prompt / PowerShell:

```cmd
wsl --set-default-version 2
wsl --update
```

## 2. Installing ROS 2 (Jazzy) on Ubuntu 24.04
Launch your Ubuntu terminal by running wsl in Command Prompt or opening Ubuntu from the Windows Start Menu. Execute the following commands:

Set up Repositories & Keys
### Enable Universe repository & install prerequisites
```cmd
sudo apt update && sudo apt install -y software-properties-common curl
sudo add-apt-repository universe -y
```
### Add the ROS 2 GPG key
```cmd
sudo curl -sSL [https://raw.githubusercontent.com/ros/rosdistro/master/ros.key](https://raw.githubusercontent.com/ros/rosdistro/master/ros.key) -o /usr/share/keyrings/ros-archive-keyring.gpg
```
### Add the repository to your sources list
```cmd
echo "deb [arch=$(dpkg --print-architecture) signed-by=/usr/share/keyrings/ros-archive-keyring.gpg] [http://packages.ros.org/ros2/ubuntu](http://packages.ros.org/ros2/ubuntu) $(. /etc/os-release && echo$UBUNTU_CODENAME) main" | sudo tee /etc/apt/sources.list.d/ros2.list > /dev/null
```

Install ROS 2 Desktop
```cmd
sudo apt update
sudo apt install -y ros-jazzy-desktop python3-rosdep
```

Initialize Rosdep & Environment
```cmd
sudo rosdep init
rosdep update
```

### Clean up any leftover ROS 1 configurations if present
```cmd
sed -i '/source \/opt\/ros\/noetic\/setup.bash/d' ~/.bashrc
```

### Automatically source ROS 2 Jazzy on shell startup
```cmd
echo "source /opt/ros/jazzy/setup.bash" >> ~/.bashrc
source ~/.bashrc
```

## 3. Recommended Development Tools
VS Code: Install the WSL extension in Windows VS Code to open and edit your Linux workspace directly (code . inside WSL).

Terminator: Useful inside WSL if you want tiled terminals in a single window:
```cmd
sudo apt install -y terminator
```

## 4. Confirmation
To confirm ROS 2 Jazzy is working, run:
```cmd
ros2 doctor
```

Congratulations, you have successfully installed ROS.
